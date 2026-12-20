<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faktur Penjualan - ACOUSTICA</title>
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
        @media print {
            .sidebar, .no-print {
                display: none !important;
            }
            .main-content {
                width: 100% !important;
                margin-left: 0 !important;
                padding: 0 !important;
            }
            body {
                background-color: #fff !important;
            }
        }
    </style>
</head>
<body>

@php
    $faktur = $sale ?? ($penjualan ?? ($item ?? (object) []));
    $idPjl = data_get($faktur, 'idpenjualan', data_get($faktur, 'id', ''));
    $tgl = data_get($faktur, 'created_at', data_get($faktur, 'timestamp', '-'));
    $kasir = data_get($faktur, 'nama_kasir', data_get($faktur, 'nama_user', data_get($faktur, 'username', '-')));
    $subtotalNilai = (float) data_get($faktur, 'subtotal_nilai', 0);
    $ppnNilai = (float) data_get($faktur, 'ppn', 0);
    $totalNilai = (float) data_get($faktur, 'total_nilai', $subtotalNilai + $ppnNilai);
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
                        <a class="nav-link" href="{{ url('/penerimaan') }}">Penerimaan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/penjualan') }}">Penjualan (POS)</a>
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
        <div class="col-md-9 col-lg-10 p-4 ms-auto main-content">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Faktur Penjualan #{{ $idPjl }}</h2>
                    <p class="text-muted mb-0">Tanggal: <strong>{{ $tgl }}</strong></p>
                </div>
                <div class="text-end">
                    <span class="badge bg-success mb-1">Status: Selesai</span>
                    <div class="small text-muted">Kasir: <strong>{{ $kasir }}</strong></div>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show no-print" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (is_countable($listDetail) ? count($listDetail) > 0 : !empty($listDetail))
                                    @foreach ($listDetail as $d)
                                        @php
                                            $namaBrg = data_get($d, 'nama_barang', data_get($d, 'nama', '-'));
                                            $hrgSatuan = (float) data_get($d, 'harga_satuan', 0);
                                            $jml = (float) data_get($d, 'jumlah', 0);
                                            $sub = (float) data_get($d, 'subtotal', $hrgSatuan * $jml);
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold">{{ $namaBrg }}</td>
                                            <td class="text-end">Rp {{ number_format($hrgSatuan, 0, ',', '.') }}</td>
                                            <td class="text-center fw-bold">{{ $jml }}</td>
                                            <td class="text-end fw-semibold">Rp {{ number_format($sub, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Tidak ada detail barang.</td>
                                    </tr>
                                @endif
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-semibold">Subtotal</td>
                                    <td class="text-end fw-semibold">Rp {{ number_format($subtotalNilai, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="text-end fw-semibold">PPN (11%)</td>
                                    <td class="text-end fw-semibold">Rp {{ number_format($ppnNilai, 0, ',', '.') }}</td>
                                </tr>
                                <tr class="table-secondary">
                                    <td colspan="3" class="text-end fw-bold fs-6">TOTAL BAYAR</td>
                                    <td class="text-end fw-bold fs-6 text-danger">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center gap-2 no-print">
                <a href="{{ url('/penjualan') }}" class="btn btn-outline-secondary px-4">Kembali ke Daftar</a>
                <button type="button" onclick="window.print()" class="btn btn-dark px-4">Cetak Faktur</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
