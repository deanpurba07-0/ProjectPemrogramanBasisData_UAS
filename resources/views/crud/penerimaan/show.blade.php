<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penerimaan - ACOUSTICA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #212529;
            color: #fff;
        }
        .sidebar-heading {
            font-size: 0.72rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6c757d;
            padding: 12px 20px 4px;
            font-weight: 700;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 9px 20px;
            border-radius: 6px;
            margin-bottom: 3px;
            font-size: 0.92rem;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            color: #fff;
            background-color: #343a40;
        }
    </style>
</head>
<body>

@php
    $pnr = $item ?? ($penerimaan ?? (object) []);
    $idPnr = data_get($pnr, 'idpenerimaan', data_get($pnr, 'id', ''));
    $tglTerima = data_get($pnr, 'created_at', '-');
    $penerima = data_get($pnr, 'nama_user', data_get($pnr, 'nama_user_penerima', data_get($pnr, 'iduser', '-')));
    $idPo = data_get($pnr, 'idpengadaan', '-');
    $vendorName = data_get($pnr, 'nama_vendor', '-');
    $tglPo = data_get($pnr, 'tanggal_pengadaan', data_get($pnr, 'timestamp', '-'));
    $st = (string) data_get($pnr, 'status', '1');
    $listDetail = $details ?? [];
@endphp

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 px-3 d-flex flex-column justify-content-between sidebar py-4">
            <div>
                <a class="navbar-brand fw-bold fs-4 text-white text-decoration-none d-block mb-3 px-2" href="{{ url('/home') }}">
                    [♫] ACOUSTICA
                </a>

                <div class="sidebar-heading">Utama</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/home') }}">Dashboard</a>
                    </li>
                </ul>

                <div class="sidebar-heading">Master Data</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/barang') }}">Barang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/satuan') }}">Satuan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/vendor') }}">Vendor</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/user') }}">Pengguna (User)</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/role') }}">Role</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/margin-penjualan') }}">Margin Penjualan</a>
                    </li>
                </ul>

                <div class="sidebar-heading">Transaksi</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/pengadaan') }}">Pengadaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/penerimaan') }}">Penerimaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/penjualan') }}">Penjualan (POS)</a>
                    </li>
                </ul>
            </div>

            <div class="px-2 pt-3">
                <form action="{{ url('/logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100 btn-sm">Logout</button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 p-4 ms-auto">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Detail Penerimaan #{{ $idPnr }}</h2>
                    <p class="text-muted mb-0">Diterima pada: <strong>{{ $tglTerima }}</strong> oleh <strong>{{ $penerima }}</strong></p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-success fs-6">Status: {{ $st }}</span>
                    <a href="{{ url('/penerimaan') }}" class="btn btn-outline-secondary">Kembali ke Daftar</a>
                </div>
            </div>

            <!-- Info Referensi PO -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="text-muted small">Referensi Pengadaan</div>
                            <div class="fw-semibold">
                                <a href="{{ url('/pengadaan/' . $idPo) }}" class="text-decoration-none">PO #{{ $idPo }}</a>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Vendor</div>
                            <div class="fw-semibold">{{ $vendorName }}</div>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Tanggal PO</div>
                            <div class="fw-semibold">{{ $tglPo }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Barang yang Diterima -->
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h5 class="mb-0 fw-semibold">Barang yang Diterima</h5>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Barang</th>
                                    <th class="text-center">Jumlah Diterima</th>
                                    <th>Harga Satuan (Locked)</th>
                                    <th>Subtotal Nilai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($listDetail as $d)
                                    @php
                                        $namaBrg = data_get($d, 'nama_barang', data_get($d, 'nama', data_get($d, 'barang_idbarang', '-')));
                                        $jmlTerima = data_get($d, 'jumlah_terima', 0);
                                        $hrgTerima = data_get($d, 'harga_satuan_terima', 0);
                                        $subTerima = data_get($d, 'sub_total_terima', (float) $jmlTerima * (float) $hrgTerima);
                                    @endphp
                                    <tr>
                                        <td class="fw-semibold">{{ $namaBrg }}</td>
                                        <td class="text-center fw-bold">{{ $jmlTerima }}</td>
                                        <td>Rp {{ number_format((float) $hrgTerima, 0, ',', '.') }}</td>
                                        <td class="fw-semibold">Rp {{ number_format((float) $subTerima, 0, ',', '.') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Tidak ada detail barang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
