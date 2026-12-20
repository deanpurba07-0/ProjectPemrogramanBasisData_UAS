<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class PengadaanController extends Controller
{
    protected const PPN_RATE = 0.11; // PPN 11%

    // cek hak akses admin atau purchasing
    protected function hasPermission(): bool
    {
        $role = session('user.nama_role') ?? null;
        return in_array($role, ['Super Admin', 'Superadmin', 'Admin', 'Staff Purchasing']);
    }

    public function index(Request $request)
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        $page = (int) $request->get('page', 1);
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $totalRow = DB::select("SELECT COUNT(*) AS cnt FROM pengadaan");
        $total = $totalRow[0]->cnt ?? 0;

        $rows = DB::select("
            SELECT
                p.idpengadaan,
                p.timestamp,
                p.subtotal_nilai,
                p.ppn,
                p.total_nilai,
                p.status,
                p.vendor_idvendor,
                p.user_iduser,
                v.nama_vendor,
                u.username AS nama_user
            FROM pengadaan p
            LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
            LEFT JOIN `user` u ON u.iduser = p.user_iduser
            ORDER BY p.idpengadaan ASC
            LIMIT ? OFFSET ?
        ", [$perPage, $offset]);

        $paginator = new LengthAwarePaginator($rows, $total, $perPage, $page, [
            'path' => request()->url(),
            'query' => request()->query(),
        ]);

        return view('crud.pengadaan.index', ['rows' => $paginator]);
    }

    public function create()
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        // ambil vendor aktif dan barang aktif
        $vendors = DB::select("SELECT idvendor, nama_vendor FROM vendor WHERE status = 'A' ORDER BY nama_vendor ASC");
        $barangs = DB::select("SELECT idbarang, nama, harga FROM barang WHERE status = 1 ORDER BY nama ASC");

        return view('crud.pengadaan.create', compact('vendors', 'barangs'));
    }

    public function store(Request $r)
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        $r->validate([
            'vendor_id' => 'required|integer',
            'items' => 'required|array|min:1',
            'items.*.idbarang' => 'required|integer',
            'items.*.harga_satuan' => 'required|numeric|min:0',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $maxRow = DB::select("SELECT MAX(idpengadaan) AS maxid FROM pengadaan");
            $newId = ($maxRow[0]->maxid ?? 0) + 1;
            $iduser = session('user.iduser') ?? 1;

            // insert header pengadaan awal
            DB::insert("
                INSERT INTO pengadaan
                (idpengadaan, timestamp, user_iduser, status, vendor_idvendor, subtotal_nilai, ppn, total_nilai)
                VALUES (?, NOW(), ?, '0', ?, 0, 0, 0)
            ", [$newId, $iduser, $r->vendor_id]);

            $maxDet = DB::select("SELECT MAX(iddetail_pengadaan) AS maxid FROM detail_pengadaan");
            $nextDetId = ($maxDet[0]->maxid ?? 0) + 1;

            $subtotalPengadaan = 0;

            foreach ($r->items as $item) {
                $hargaSatuan = (float) $item['harga_satuan'];
                $jumlah = (int) $item['jumlah'];
                $subTotal = round($hargaSatuan * $jumlah);
                $subtotalPengadaan += $subTotal;

                // insert detail item pengadaan
                DB::insert("
                    INSERT INTO detail_pengadaan
                    (iddetail_pengadaan, harga_satuan, jumlah, sub_total, idbarang, idpengadaan)
                    VALUES (?, ?, ?, ?, ?, ?)
                ", [
                    $nextDetId,
                    $hargaSatuan,
                    $jumlah,
                    $subTotal,
                    $item['idbarang'],
                    $newId
                ]);
                $nextDetId++;
            }

            // hitung PPN 11% dan total nilai pengadaan
            $ppn = round($subtotalPengadaan * self::PPN_RATE);
            $totalNilai = round($subtotalPengadaan + $ppn);

            DB::update("
                UPDATE pengadaan
                SET subtotal_nilai = ?, ppn = ?, total_nilai = ?
                WHERE idpengadaan = ?
            ", [$subtotalPengadaan, $ppn, $totalNilai, $newId]);

            DB::commit();
            return redirect()->route('pengadaan.index')->with('success', 'PO berhasil dibuat (ID: ' . $newId . ')');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        if (!$this->hasPermission()) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized');
        }

        $header = DB::select("
            SELECT
                p.*,
                v.nama_vendor,
                u.username AS nama_user
            FROM pengadaan p
            LEFT JOIN vendor v ON v.idvendor = p.vendor_idvendor
            LEFT JOIN `user` u ON u.iduser = p.user_iduser
            WHERE p.idpengadaan = ?
            LIMIT 1
        ", [$id]);

        if (!$header) {
            return redirect()->route('pengadaan.index');
        }

        $details = DB::select("
            SELECT
                dp.*,
                b.nama AS nama_barang
            FROM detail_pengadaan dp
            LEFT JOIN barang b ON b.idbarang = dp.idbarang
            WHERE dp.idpengadaan = ?
            ORDER BY dp.iddetail_pengadaan ASC
        ", [$id]);

        return view('crud.pengadaan.show', ['item' => $header[0], 'details' => $details]);
    }
}
