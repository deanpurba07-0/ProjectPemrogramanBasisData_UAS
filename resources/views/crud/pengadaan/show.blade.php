<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengadaan - ACOUSTICA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background-color: #f8f9fa;
            color: #212529;
        }
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 240px;
            min-width: 240px;
            background-color: #212529;
            color: #fff;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sidebar-brand {
            font-size: 1.25rem;
            font-weight: 700;
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 0 8px 14px;
        }
        .sidebar-heading {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #adb5bd;
            padding: 12px 8px 4px;
            font-weight: 700;
        }
        .sidebar ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .sidebar .nav-link {
            display: block;
            color: #adb5bd;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 6px;
            margin-bottom: 3px;
            font-size: 0.92rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background-color: #343a40;
        }
        .main-content {
            flex: 1;
            padding: 28px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 16px;
            margin-bottom: 24px;
        }
        .card-box {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
            padding: 20px;
            margin-bottom: 20px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
        }
        .info-label {
            font-size: 0.82rem;
            color: #6c757d;
            margin-bottom: 4px;
        }
        .info-value {
            font-weight: 600;
            color: #212529;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #e9ecef;
            text-align: left;
        }
        th {
            background: #f8f9fa;
            font-weight: 600;
        }
        .btn-back {
            display: inline-block;
            padding: 8px 14px;
            border: 1px solid #6c757d;
            color: #495057;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.9rem;
            background: #fff;
        }
        .badge-status {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.82rem;
            font-weight: 600;
            background: #ffc107;
            color: #212529;
        }
    </style>
</head>
<body>

@php
    $po = $item ?? ($pengadaan ?? (object) []);
    $idPo = data_get($po, 'idpengadaan', data_get($po, 'id', ''));
    $tglPo = data_get($po, 'timestamp', data_get($po, 'created_at', '-'));
    $vendorName = data_get($po, 'nama_vendor', data_get($po, 'vendor_idvendor', '-'));
    $pembuat = data_get($po, 'nama_user', data_get($po, 'username', data_get($po, 'user_iduser', '-')));
    $stVal = (string) data_get($po, 'status', '0');
    $stLabel = in_array($stVal, ['1', 'selesai', 'Selesai', 'completed', 'Completed'], true) ? 'Selesai' : 'Proses';
    $subtotal = (float) data_get($po, 'subtotal_nilai', 0);
    $ppn = (float) data_get($po, 'ppn', 0);
    $total = (float) data_get($po, 'total_nilai', $subtotal + $ppn);
    $listDetail = $details ?? [];
@endphp

<div class="app-wrapper">
    <aside class="sidebar">
        <div>
            <a class="sidebar-brand" href="{{ url('/home') }}">[♫] ACOUSTICA</a>

            <div class="sidebar-heading">Utama</div>
            <ul>
                <li><a class="nav-link" href="{{ url('/home') }}">Dashboard</a></li>
            </ul>

            <div class="sidebar-heading">Master Data</div>
            <ul>
                <li><a class="nav-link" href="{{ url('/barang') }}">Barang</a></li>
                <li><a class="nav-link" href="{{ url('/satuan') }}">Satuan</a></li>
                <li><a class="nav-link" href="{{ url('/vendor') }}">Vendor</a></li>
                <li><a class="nav-link" href="{{ url('/user') }}">Pengguna (User)</a></li>
                <li><a class="nav-link" href="{{ url('/role') }}">Role</a></li>
                <li><a class="nav-link" href="{{ url('/margin-penjualan') }}">Margin Penjualan</a></li>
            </ul>

            <div class="sidebar-heading">Transaksi</div>
            <ul>
                <li><a class="nav-link active" href="{{ url('/pengadaan') }}">Pengadaan</a></li>
                <li><a class="nav-link" href="{{ url('/penerimaan') }}">Penerimaan</a></li>
                <li><a class="nav-link" href="{{ url('/penjualan') }}">Penjualan (POS)</a></li>
            </ul>
        </div>

        <div style="padding-top: 16px;">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button type="submit" style="width:100%; padding:7px 10px; border-radius:6px; border:1px solid #f8f9fa; background:transparent; color:#fff; cursor:pointer;">Logout</button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <div>
                <h2 style="margin:0 0 4px; font-weight:700;">Detail Pengadaan #{{ $idPo }}</h2>
                <div style="color:#6c757d; font-size:0.92rem;">Rincian Purchase Order (PO) pada sistem ACOUSTICA</div>
            </div>
            <div style="display:flex; align-items:center; gap:10px;">
                <span class="badge-status">Status: {{ $stLabel }}</span>
                <a href="{{ url('/pengadaan') }}" class="btn-back">Kembali</a>
            </div>
        </div>

        <div class="card-box">
            <div class="info-grid">
                <div>
                    <div class="info-label">No. PO</div>
                    <div class="info-value">#{{ $idPo }}</div>
                </div>
                <div>
                    <div class="info-label">Tanggal PO</div>
                    <div class="info-value">{{ $tglPo }}</div>
                </div>
                <div>
                    <div class="info-label">Vendor</div>
                    <div class="info-value">{{ $vendorName }}</div>
                </div>
                <div>
                    <div class="info-label">Pembuat (User)</div>
                    <div class="info-value">{{ $pembuat }}</div>
                </div>
            </div>
        </div>

        <div class="card-box">
            <h5 style="margin:0 0 14px; font-weight:600;">Daftar Barang Dipesan</h5>
            <table>
                <thead>
                    <tr>
                        <th>Barang</th>
                        <th style="text-align:right;">Harga Satuan</th>
                        <th style="text-align:center;">Jumlah</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @if (is_countable($listDetail) ? count($listDetail) > 0 : !empty($listDetail))
                        @foreach ($listDetail as $d)
                            @php
                                $namaBrg = data_get($d, 'nama_barang', data_get($d, 'nama', data_get($d, 'idbarang', '-')));
                                $hrg = (float) data_get($d, 'harga_satuan', 0);
                                $jml = (float) data_get($d, 'jumlah', 0);
                                $sub = (float) data_get($d, 'sub_total', $hrg * $jml);
                            @endphp
                            <tr>
                                <td style="font-weight:600;">{{ $namaBrg }}</td>
                                <td style="text-align:right;">Rp {{ number_format($hrg, 0, ',', '.') }}</td>
                                <td style="text-align:center; font-weight:700;">{{ $jml }}</td>
                                <td style="text-align:right; font-weight:600;">Rp {{ number_format($sub, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" style="text-align:center; color:#6c757d; padding:20px;">Tidak ada detail barang.</td>
                        </tr>
                    @endif
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right; font-weight:600;">Subtotal</td>
                        <td style="text-align:right; font-weight:600;">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align:right; font-weight:600;">PPN</td>
                        <td style="text-align:right; font-weight:600;">Rp {{ number_format($ppn, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" style="text-align:right; font-weight:700;">Total Nilai</td>
                        <td style="text-align:right; font-weight:700;">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </main>
</div>

</body>
</html>
