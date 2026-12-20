<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class PenjualanController extends Controller
{
    protected const PPN_RATE = 0.11; // PPN 11%

    // cek role admin atau staff
    protected function hasPermission(): bool
    {
        $role = session('user.nama_role') ?? null;
        return in_array($role, ['Super Admin', 'Superadmin', 'Admin', 'Staff', 'Kasir', 'Kasir / Penjualan']);
    }

    protected function getActiveMargin(): array
    {
        $marginRow = DB::select("
            SELECT idmargin_penjualan, persen
            FROM margin_penjualan
            WHERE status = 1
            ORDER BY idmargin_penjualan DESC
            LIMIT 1
        ");

        return [
            'id' => $marginRow[0]->idmargin_penjualan ?? null,
            'persen' => (float) ($marginRow[0]->persen ?? 0),
        ];
    }

    public function index(Request $request)
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        $page = (int) $request->get('page', 1);
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $totalRow = DB::select("SELECT COUNT(*) AS cnt FROM penjualan");
        $total = $totalRow[0]->cnt ?? 0;

        $rows = DB::select("
            SELECT p.*, u.username AS nama_kasir
            FROM penjualan p
            LEFT JOIN `user` u ON u.iduser = p.iduser
            ORDER BY p.idpenjualan ASC
            LIMIT ? OFFSET ?
        ", [$perPage, $offset]);

        $paginator = new LengthAwarePaginator($rows, $total, $perPage, $page, [
            'path' => request()->url(),
            'query' => request()->query(),
        ]);

        return view('crud.penjualan.index', ['rows' => $paginator]);
    }

    public function create()
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        $margin = $this->getActiveMargin();
        $marginMultiplier = 1 + ($margin['persen'] / 100);
        $ppnMultiplier = 1 + self::PPN_RATE;

        // harga_jual = harga beli + margin aktif (sebelum PPN)
        // harga_jual_ppn / harga = harga jual + PPN 11% (untuk referensi tampilan POS jika dibutuhkan)
        $barangs = DB::select("
            SELECT
                b.idbarang,
                b.nama,
                b.harga AS harga_beli,
                ROUND(b.harga * ?) AS harga_jual,
                ROUND(ROUND(b.harga * ?) * ?) AS harga_jual_ppn,
                ROUND(b.harga * ?) AS harga,
                COALESCE(b.stok, 0) AS stok_saat_ini
            FROM barang b
            WHERE b.status = 1
            ORDER BY b.idbarang ASC
        ", [$marginMultiplier, $marginMultiplier, $ppnMultiplier, $marginMultiplier]);

        return view('crud.penjualan.create', compact('barangs'));
    }

    public function store(Request $request)
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.idbarang' => 'required|integer',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $maxRow = DB::select("SELECT MAX(idpenjualan) AS maxid FROM penjualan");
            $newId = ($maxRow[0]->maxid ?? 0) + 1;
            $iduser = session('user.iduser') ?? 1;

            $margin = $this->getActiveMargin();
            $idMargin = $margin['id'];
            $marginMultiplier = 1 + ($margin['persen'] / 100);

            DB::insert("
                INSERT INTO penjualan
                (idpenjualan, created_at, subtotal_nilai, ppn, total_nilai, iduser, idmargin_penjualan)
                VALUES (?, NOW(), 0, 0, 0, ?, ?)
            ", [$newId, $iduser, $idMargin]);

            $maxDet = DB::select("SELECT MAX(iddetail_penjualan) AS maxid FROM detail_penjualan");
            $nextDetId = ($maxDet[0]->maxid ?? 0) + 1;

            $subtotalHeader = 0;

            foreach ($request->items as $item) {
                $barang = DB::select("SELECT harga FROM barang WHERE idbarang = ? LIMIT 1", [$item['idbarang']]);
                if (empty($barang)) {
                    throw new \Exception("Barang dengan ID {$item['idbarang']} tidak ditemukan.");
                }

                $hargaBeli = (float) ($barang[0]->harga ?? 0);
                $hargaJual = round($hargaBeli * $marginMultiplier); // harga jual sebelum PPN (misal: 16.875)
                $qty = (int) $item['jumlah'];
                $sub = round($hargaJual * $qty); // subtotal item sebelum PPN (misal: 8 * 16.875 = 135.000)

                $subtotalHeader += $sub;

                // insert detail penjualan -> memicu trigger kurangi stok barang & catat kartu_stok
                DB::insert("
                    INSERT INTO detail_penjualan
                    (iddetail_penjualan, harga_satuan, jumlah, subtotal, penjualan_idpenjualan, idbarang)
                    VALUES (?, ?, ?, ?, ?, ?)
                ", [
                    $nextDetId, $hargaJual, $qty, $sub, $newId, $item['idbarang']
                ]);
                $nextDetId++;
            }

            // Hitung PPN 11% dan Total Bayar dari subtotal (DPP)
            $ppnHeader = round($subtotalHeader * self::PPN_RATE); // misal: 135.000 * 0.11 = 14.850
            $totalHeader = round($subtotalHeader + $ppnHeader); // misal: 135.000 + 14.850 = 149.850

            DB::update("
                UPDATE penjualan
                SET subtotal_nilai = ?,
                    ppn = ?,
                    total_nilai = ?
                WHERE idpenjualan = ?
            ", [$subtotalHeader, $ppnHeader, $totalHeader, $newId]);

            DB::commit();
            return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil. ID: ' . $newId);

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

        $sales = DB::select("
            SELECT p.*, u.username AS nama_kasir
            FROM penjualan p
            LEFT JOIN `user` u ON u.iduser = p.iduser
            WHERE p.idpenjualan = ?
            LIMIT 1
        ", [$id]);

        if (empty($sales)) {
            return redirect()->route('penjualan.index')->with('error', 'Transaksi tidak ditemukan');
        }
        $sale = $sales[0];

        $details = DB::select("
            SELECT dp.*, b.nama AS nama_barang
            FROM detail_penjualan dp
            LEFT JOIN barang b ON b.idbarang = dp.idbarang
            WHERE dp.penjualan_idpenjualan = ?
            ORDER BY dp.iddetail_penjualan ASC
        ", [$id]);

        return view('crud.penjualan.show', compact('sale', 'details'));
    }
}
