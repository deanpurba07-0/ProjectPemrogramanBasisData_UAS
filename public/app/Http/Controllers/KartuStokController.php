<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index()
    {
        if (! session('user')) {
            return redirect()->route('login');
        }

        $role = session('user.nama_role');

        $kartuStok = DB::select("
            SELECT
                ks.idkartu_stok,
                ks.jenis_transaksi,
                ks.masuk,
                ks.keluar,
                ks.stock,
                ks.created_at,
                ks.idtransaksi,
                ks.idbarang,
                b.nama AS nama_barang
            FROM `kartu_stok` ks
            LEFT JOIN `barang` b ON b.idbarang = ks.idbarang
            ORDER BY ks.idkartu_stok ASC
        ");

        return view('crud.kartu_stok.index', compact('kartuStok', 'role'));
    }
}
