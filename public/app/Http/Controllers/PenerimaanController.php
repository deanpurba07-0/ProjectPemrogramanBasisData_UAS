<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class PenerimaanController extends Controller
{
    // cek role admin atau gudang
    protected function hasPermission(): bool
    {
        $role = session('user.nama_role') ?? null;
        return in_array($role, ['Super Admin', 'Superadmin', 'Admin', 'Gudang']);
    }

    public function index(Request $request)
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        $page = (int) $request->get('page', 1);
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $totalRow = DB::select("SELECT COUNT(*) AS cnt FROM view_penerimaan_pengadaan_user");
        $total = $totalRow[0]->cnt ?? 0;

        $rows = DB::select("
            SELECT * FROM view_penerimaan_pengadaan_user
            ORDER BY idpenerimaan ASC
            LIMIT ? OFFSET ?
        ", [$perPage, $offset]);

        $paginator = new LengthAwarePaginator($rows, $total, $perPage, $page, [
            'path' => request()->url(),
            'query' => request()->query(),
        ]);

        return view('crud.penerimaan.index', ['rows' => $paginator]);
    }

    public function create()
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        $rawPengadaans = DB::select("
            SELECT p.idpengadaan, p.timestamp, p.total_nilai, v.nama_vendor
            FROM pengadaan p
            LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
            ORDER BY p.idpengadaan ASC
            LIMIT 100
        ");

        $pengadaans = [];

        // filter pengadaan yang masih punya sisa barang belum diterima
        foreach ($rawPengadaans as $p) {
            $p->details = DB::select("
                SELECT
                    dp.idbarang,
                    b.nama AS nama_barang,
                    dp.jumlah AS qty_pesan,
                    (
                        SELECT COALESCE(SUM(dpr.jumlah_terima), 0)
                        FROM detail_penerimaan dpr
                        JOIN penerimaan pr ON pr.idpenerimaan = dpr.idpenerimaan
                        WHERE pr.idpengadaan = dp.idpengadaan AND dpr.barang_idbarang = dp.idbarang
                    ) AS qty_sudah_terima
                FROM detail_pengadaan dp
                LEFT JOIN barang b ON b.idbarang = dp.idbarang
                WHERE dp.idpengadaan = ?
                ORDER BY dp.iddetail_pengadaan ASC
            ", [$p->idpengadaan]);

            $masihButuh = false;
            foreach ($p->details as $d) {
                if ($d->qty_pesan > $d->qty_sudah_terima) {
                    $masihButuh = true;
                    break;
                }
            }

            if ($masihButuh) {
                $pengadaans[] = $p;
            }
        }

        return view('crud.penerimaan.create', compact('pengadaans'));
    }

    public function store(Request $request)
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        $request->validate([
            'idpengadaan' => 'required|integer',
            'items' => 'required|array|min:1',
        ]);

        $idpengadaan = (int) $request->idpengadaan;
        $iduser = session('user.iduser') ?? 1;

        DB::beginTransaction();
        try {
            $maxId = DB::select("SELECT MAX(idpenerimaan) AS maxid FROM penerimaan");
            $newId = ($maxId[0]->maxid ?? 0) + 1;

            DB::insert("
                INSERT INTO penerimaan (idpenerimaan, created_at, status, idpengadaan, iduser)
                VALUES (?, NOW(), '1', ?, ?)
            ", [$newId, $idpengadaan, $iduser]);

            $maxDet = DB::select("SELECT MAX(iddetail_penerimaan) AS maxid FROM detail_penerimaan");
            $nextDetId = ($maxDet[0]->maxid ?? 0) + 1;
            $itemsInserted = 0;

            foreach ($request->items as $item) {
                $qtyTerima = (int) ($item['jumlah_terima'] ?? 0);
                $idBarang = (int) ($item['idbarang'] ?? 0);

                if ($qtyTerima > 0) {
                    // cek sisa qty yang boleh diterima untuk PO ini
                    $poItem = DB::select("
                        SELECT
                            dp.jumlah AS qty_pesan,
                            dp.harga_satuan,
                            (
                                SELECT COALESCE(SUM(dpr.jumlah_terima), 0)
                                FROM detail_penerimaan dpr
                                JOIN penerimaan pr ON pr.idpenerimaan = dpr.idpenerimaan
                                WHERE pr.idpengadaan = dp.idpengadaan AND dpr.barang_idbarang = dp.idbarang
                            ) AS qty_sudah_terima
                        FROM detail_pengadaan dp
                        WHERE dp.idpengadaan = ? AND dp.idbarang = ?
                        LIMIT 1
                    ", [$idpengadaan, $idBarang]);

                    if (empty($poItem)) {
                        throw new \Exception("Barang ID #{$idBarang} tidak terdaftar pada PO #{$idpengadaan}.");
                    }

                    $sisaPo = (int) $poItem[0]->qty_pesan - (int) $poItem[0]->qty_sudah_terima;
                    if ($qtyTerima > $sisaPo) {
                        throw new \Exception("Jumlah terima ({$qtyTerima}) melebihi sisa pesanan PO ({$sisaPo}).");
                    }

                    // pakai harga beli dari PO (atau fallback ke harga master barang)
                    $hargaSatuan = (float) ($poItem[0]->harga_satuan ?? 0);
                    if ($hargaSatuan <= 0) {
                        $barangRow = DB::select("SELECT harga FROM barang WHERE idbarang = ? LIMIT 1", [$idBarang]);
                        $hargaSatuan = (float) ($barangRow[0]->harga ?? 0);
                    }

                    $subTotal = round($qtyTerima * $hargaSatuan);

                    // insert detail penerimaan -> memicu trigger tambah stok barang & catat kartu_stok
                    DB::insert("
                        INSERT INTO detail_penerimaan
                        (iddetail_penerimaan, idpenerimaan, barang_idbarang, jumlah_terima, harga_satuan_terima, sub_total_terima)
                        VALUES (?, ?, ?, ?, ?, ?)
                    ", [
                        $nextDetId, $newId, $idBarang, $qtyTerima, $hargaSatuan, $subTotal
                    ]);

                    $nextDetId++;
                    $itemsInserted++;
                }
            }

            if ($itemsInserted == 0) {
                throw new \Exception("Tidak ada barang yang diterima (jumlah 0 semua).");
            }

            // cek apakah seluruh item pada PO sudah diterima lengkap; jika ya, ubah status PO jadi '1' (Selesai)
            $sisaSemua = DB::select("
                SELECT COUNT(*) AS belum_selesai
                FROM detail_pengadaan dp
                WHERE dp.idpengadaan = ?
                  AND dp.jumlah > (
                      SELECT COALESCE(SUM(dpr.jumlah_terima), 0)
                      FROM detail_penerimaan dpr
                      JOIN penerimaan pr ON pr.idpenerimaan = dpr.idpenerimaan
                      WHERE pr.idpengadaan = dp.idpengadaan AND dpr.barang_idbarang = dp.idbarang
                  )
            ", [$idpengadaan]);

            if (($sisaSemua[0]->belum_selesai ?? 1) == 0) {
                DB::update("UPDATE pengadaan SET status = '1' WHERE idpengadaan = ?", [$idpengadaan]);
            }

            DB::commit();
            return redirect()->route('penerimaan.show', $newId)->with('success', 'Penerimaan berhasil disimpan. ID: ' . $newId);

        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            if (($e->errorInfo[1] ?? null) == 1644) {
                return back()->with('error', 'Gagal: ' . $e->errorInfo[2])->withInput();
            }
            return back()->with('error', 'Database Error: ' . $e->getMessage())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'System Error: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        $header = DB::select("SELECT * FROM view_penerimaan_pengadaan_user WHERE idpenerimaan = ? LIMIT 1", [$id]);
        if (!$header) {
            return redirect()->route('penerimaan.index');
        }

        $details = DB::select("
            SELECT
                dpr.iddetail_penerimaan,
                dpr.idpenerimaan,
                dpr.barang_idbarang,
                dpr.jumlah_terima,
                dpr.harga_satuan_terima,
                dpr.sub_total_terima,
                b.nama AS nama_barang
            FROM detail_penerimaan dpr
            LEFT JOIN barang b ON b.idbarang = dpr.barang_idbarang
            WHERE dpr.idpenerimaan = ?
            ORDER BY dpr.iddetail_penerimaan ASC
        ", [$id]);

        return view('crud.penerimaan.show', ['item' => $header[0], 'details' => $details]);
    }
}
