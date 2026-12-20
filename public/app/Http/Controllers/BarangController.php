<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class BarangController extends Controller
{
    protected $table = 'barang';
    protected $pk = 'idbarang';

    // cek role admin
    protected function ensureAdmin()
    {
        $role = session('user.nama_role') ?? null;
        if (!in_array($role, ['Super Admin', 'Superadmin', 'Admin'])) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized')->send();
        }
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $status = $request->get('status', 'all');
        $page = (int) $request->get('page', 1);
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        // ambil persentase margin aktif saat ini (hanya 1 margin yang aktif)
        $marginRow = DB::select("
            SELECT persen
            FROM margin_penjualan
            WHERE status = 1
            ORDER BY idmargin_penjualan DESC
            LIMIT 1
        ");
        $marginPersen = (float) ($marginRow[0]->persen ?? 0);

        $whereSql = "";
        $params = [];

        if ($status === '1' || $status === '0') {
            $whereSql = "WHERE b.status = ?";
            $params[] = (int) $status;
        }

        $countSql = "SELECT COUNT(*) AS cnt FROM barang b LEFT JOIN satuan s ON b.idsatuan = s.idsatuan " . $whereSql;
        $totalRow = DB::select($countSql, $params);
        $total = $totalRow[0]->cnt ?? 0;

        $finalSql = "SELECT
                        b.idbarang,
                        b.jenis,
                        b.nama,
                        b.idsatuan,
                        b.status,
                        b.harga AS harga_beli,
                        ROUND(b.harga + (b.harga * (? / 100))) AS harga_jual,
                        s.nama_satuan
                     FROM barang b
                     LEFT JOIN satuan s ON b.idsatuan = s.idsatuan
                     " . $whereSql . "
                     ORDER BY b.idbarang ASC LIMIT ? OFFSET ?";
        $finalParams = array_merge([$marginPersen], $params, [$perPage, $offset]);

        $rows = DB::select($finalSql, $finalParams);

        // hitung total barang lewat function
        $hitungRow = DB::select("SELECT fn_hitung_barang() AS total_barang");
        $totalBarangFn = $hitungRow[0]->total_barang ?? $total;

        $paginator = new LengthAwarePaginator($rows, $total, $perPage, $page, [
            'path' => request()->url(),
            'query' => request()->query(),
        ]);

        return view('crud.barang.index', [
            'rows' => $paginator,
            'status' => $status,
            'totalBarangFn' => $totalBarangFn,
            'marginPersen' => $marginPersen,
        ]);
    }

    public function create()
    {
        $this->ensureAdmin();
        $satuan = DB::select("SELECT * FROM satuan WHERE status = 1 ORDER BY nama_satuan ASC");
        return view('crud.barang.create', compact('satuan'));
    }

    public function store(Request $r)
    {
        $this->ensureAdmin();
        $r->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|string|max:50',
            'idsatuan' => 'required|integer',
            'harga' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:0,1'
        ]);

        $status = (int) ($r->status ?? 1);
        $harga = (float) ($r->harga ?? 0);

        // urutan sesuai sp: jenis, nama, idsatuan, status, harga
        DB::statement("CALL sp_tambah_barang(?, ?, ?, ?, ?)", [
            $r->jenis,
            $r->nama,
            $r->idsatuan,
            $status,
            $harga,
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil ditambahkan');
    }

    public function show($id)
    {
        $this->ensureAdmin();
        return redirect()->route('barang.edit', $id);
    }

    public function edit($id)
    {
        $this->ensureAdmin();
        $items = DB::select("SELECT * FROM barang WHERE idbarang = ? LIMIT 1", [$id]);
        if (!$items) {
            return redirect()->route('barang.index')->with('error', 'Data tidak ditemukan');
        }

        $item = $items[0];
        $satuan = DB::select("SELECT * FROM satuan WHERE status = 1 ORDER BY nama_satuan ASC");

        return view('crud.barang.edit', compact('item', 'satuan'));
    }

    public function update(Request $r, $id)
    {
        $this->ensureAdmin();
        $r->validate([
            'nama' => 'required|string|max:100',
            'jenis' => 'required|string|max:50',
            'idsatuan' => 'required|integer',
            'harga' => 'nullable|numeric|min:0',
            'status' => 'nullable|in:0,1'
        ]);

        DB::update("UPDATE barang SET jenis=?, nama=?, idsatuan=?, status=?, harga=? WHERE idbarang=?", [
            $r->jenis,
            $r->nama,
            $r->idsatuan,
            $r->status ?? 1,
            $r->harga ?? 0,
            $id
        ]);

        return redirect()->route('barang.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->ensureAdmin();

        try {
            DB::delete("DELETE FROM barang WHERE idbarang = ?", [$id]);
            return redirect()->route('barang.index')->with('success', 'Barang berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->errorInfo[1] == 1451) {
                return back()->with('error', 'Barang masih dipakai di transaksi, nonaktifkan saja lewat edit.');
            }
            return back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }
}
