<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class VendorController extends Controller
{
    protected $table = 'vendor';
    protected $pk = 'idvendor';

    // cek hak akses admin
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

        $whereSql = "";
        $params = [];

        if (in_array($status, ['A', '1', '0'], true)) {
            $whereSql = "WHERE `status` = ?";
            $params[] = $status;
        }

        $totalRow = DB::select("SELECT COUNT(*) AS cnt FROM `{$this->table}` {$whereSql}", $params);
        $total = $totalRow[0]->cnt ?? 0;

        $rows = DB::select(
            "SELECT * FROM `{$this->table}` {$whereSql} ORDER BY `{$this->pk}` ASC LIMIT ? OFFSET ?",
            array_merge($params, [$perPage, $offset])
        );

        $paginator = new LengthAwarePaginator($rows, $total, $perPage, $page, [
            'path' => request()->url(),
            'query' => request()->query(),
        ]);

        return view('crud.vendor.index', [
            'rows' => $paginator,
            'status' => $status,
        ]);
    }

    public function create()
    {
        $this->ensureAdmin();
        return view('crud.vendor.create');
    }

    public function store(Request $r)
    {
        $this->ensureAdmin();

        $r->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|string|max:1',
            'status' => 'nullable|string|max:5',
        ]);

        $maxRow = DB::select("SELECT MAX(`{$this->pk}`) AS maxid FROM `{$this->table}`");
        $newId = ($maxRow[0]->maxid ?? 0) + 1;
        $status = $r->status ?? 'A';

        // insert vendor baru dengan id berurutan
        DB::insert("
            INSERT INTO `{$this->table}` (idvendor, nama_vendor, badan_hukum, status)
            VALUES (?, ?, ?, ?)
        ", [
            $newId,
            $r->nama_vendor,
            $r->badan_hukum,
            $status,
        ]);

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil ditambahkan');
    }

    public function show($id)
    {
        $this->ensureAdmin();
        return redirect()->route('vendor.edit', $id);
    }

    public function edit($id)
    {
        $this->ensureAdmin();
        $items = DB::select("SELECT * FROM `{$this->table}` WHERE `{$this->pk}` = ? LIMIT 1", [$id]);
        if (!$items) {
            return redirect()->route('vendor.index')->with('error', 'Data tidak ditemukan');
        }

        return view('crud.vendor.edit', ['item' => $items[0]]);
    }

    public function update(Request $r, $id)
    {
        $this->ensureAdmin();

        $r->validate([
            'nama_vendor' => 'required|string|max:100',
            'badan_hukum' => 'required|string|max:1',
            'status' => 'nullable|string|max:5',
        ]);

        $status = $r->status ?? 'A';

        DB::update("
            UPDATE `{$this->table}`
            SET nama_vendor = ?, badan_hukum = ?, status = ?
            WHERE `{$this->pk}` = ?
        ", [
            $r->nama_vendor,
            $r->badan_hukum,
            $status,
            $id,
        ]);

        return redirect()->route('vendor.index')->with('success', 'Vendor berhasil diperbarui');
    }

    public function destroy($id)
    {
        $this->ensureAdmin();

        try {
            DB::delete("DELETE FROM `{$this->table}` WHERE `{$this->pk}` = ?", [$id]);
            return redirect()->route('vendor.index')->with('success', 'Vendor berhasil dihapus permanen');
        } catch (\Illuminate\Database\QueryException $e) {
            // cegah error jika vendor masih direferensikan di pengadaan
            if (($e->errorInfo[1] ?? null) == 1451) {
                return back()->with('error', 'Gagal Hapus: Vendor ini sudah memiliki riwayat transaksi Pengadaan. Silakan non-aktifkan saja.');
            }
            return back()->with('error', $e->getMessage());
        }
    }
}

