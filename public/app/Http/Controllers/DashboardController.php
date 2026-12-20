<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // pastikan user sudah login sebelum membuka dashboard
        if (! session('user')) {
            return redirect()->route('login');
        }

        $role = session('user.nama_role');

        // hitung total omset dari transaksi penjualan
        $omsetRow = DB::select("SELECT SUM(total_nilai) AS total FROM penjualan");
        $totalOmset = $omsetRow[0]->total ?? 0;

        // hitung total pengeluaran pengadaan via function database
        $pengadaanRow = DB::select("SELECT hitung_total_pengadaan() AS total");
        $totalPengadaan = $pengadaanRow[0]->total ?? 0;

        // hitung total transaksi penjualan via function database
        $penjualanRow = DB::select("SELECT hitung_total_penjualan() AS total");
        $totalPenjualan = $penjualanRow[0]->total ?? 0;

        // ambil daftar minat pasar lewat stored procedure lalu ambil 5 teratas
        $minatPasar = DB::select("CALL sp_minat_pasar(NULL, NULL)");
        $top5 = array_slice($minatPasar, 0, 5);

        return view('dashboard', compact(
            'totalOmset',
            'totalPengadaan',
            'totalPenjualan',
            'top5',
            'role'
        ));
    }
}
