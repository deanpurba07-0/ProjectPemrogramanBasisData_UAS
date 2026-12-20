<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ACOUSTICA</title>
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
                            <a class="nav-link active" href="{{ url('/home') }}">Dashboard</a>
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
                            <a class="nav-link" href="{{ url('/penjualan') }}">Penjualan (POS)</a>
                        </li>
                        @if (\Illuminate\Support\Facades\Route::has('kartu-stok.index'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('kartu-stok.index') }}">Kartu Stok</a>
                            </li>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('retur.index'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('retur.index') }}">Retur</a>
                            </li>
                        @endif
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
                        <h2 class="fw-bold text-dark mb-1">Dashboard Utama</h2>
                        <p class="text-muted mb-0">Sistem Pengelolaan Inventaris Toko Alat Musik</p>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        @if (isset($marginAktif))
                            <span class="badge bg-dark px-3 py-2">Margin Aktif: {{ $marginAktif }}%</span>
                        @endif
                        <span class="badge bg-secondary px-3 py-2">Role: {{ $role ?? 'User' }}</span>
                    </div>
                </div>

                <!-- Ringkasan Nilai Transaksi -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small fw-semibold">Total Omset Penjualan</div>
                                <h4 class="fw-bold text-dark mt-2 mb-0">
                                    Rp {{ number_format($totalOmset ?? 0, 0, ',', '.') }}
                                </h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small fw-semibold">Total Pengeluaran Pengadaan</div>
                                <h4 class="fw-bold text-dark mt-2 mb-0">
                                    Rp {{ number_format($totalPengadaan ?? 0, 0, ',', '.') }}
                                </h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body p-4">
                                <div class="text-muted small fw-semibold">Total Transaksi Penjualan</div>
                                <h4 class="fw-bold text-dark mt-2 mb-0">
                                    Rp {{ number_format($totalPenjualan ?? 0, 0, ',', '.') }}
                                </h4>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Top 5 Minat Pasar -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-dark mb-3">Top 5 Barang Terlaris (Minat Pasar)</h5>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Nama Barang</th>
                                        <th class="text-end">Total Terjual</th>
                                        <th class="text-end">Total Pendapatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($top5 ?? [] as $index => $item)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ $item->nama_barang ?? '-' }}</td>
                                            <td class="text-end">{{ number_format($item->total_terjual ?? 0, 0, ',', '.') }}</td>
                                            <td class="text-end">Rp {{ number_format($item->total_pendapatan ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">Belum ada data penjualan.</td>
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
