<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Stok - ACOUSTICA</title>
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
                            <a class="nav-link" href="{{ url('/penjualan') }}">Penjualan (POS)</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ url('/kartu-stok') }}">Kartu Stok</a>
                        </li>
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
                        <h2 class="fw-bold text-dark mb-1">Kartu Stok</h2>
                        <p class="text-muted mb-0">Riwayat mutasi stok barang masuk ('M') dan keluar ('K') secara kronologis</p>
                    </div>
                    <span class="badge bg-secondary px-3 py-2">Role: {{ $role ?? 'User' }}</span>
                </div>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Waktu</th>
                                        <th>Barang</th>
                                        <th class="text-center">Jenis</th>
                                        <th class="text-end">Masuk</th>
                                        <th class="text-end">Keluar</th>
                                        <th class="text-end">Sisa Stok</th>
                                        <th class="text-center">Ref. Transaksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($kartuStok ?? [] as $ks)
                                        @php
                                            $jenis = strtoupper((string) ($ks->jenis_transaksi ?? ''));
                                            $labelJenis = $jenis === 'M' ? 'Masuk (M)' : ($jenis === 'K' ? 'Keluar (K)' : ($jenis ?: '-'));
                                            $badgeClass = $jenis === 'M' ? 'bg-success' : ($jenis === 'K' ? 'bg-danger' : 'bg-secondary');

                                            $masuk = max(0, (int) ($ks->masuk ?? 0));
                                            $keluar = abs((int) ($ks->keluar ?? 0));
                                            $sisaStok = (int) ($ks->stock ?? 0);
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold">#{{ $ks->idkartu_stok ?? '-' }}</td>
                                            <td>{{ $ks->created_at ?? '-' }}</td>
                                            <td class="fw-semibold">{{ $ks->nama_barang ?? ('Barang #' . ($ks->idbarang ?? '-')) }}</td>
                                            <td class="text-center">
                                                <span class="badge {{ $badgeClass }}">{{ $labelJenis }}</span>
                                            </td>
                                            <td class="text-end fw-semibold {{ $masuk > 0 ? 'text-success' : 'text-muted' }}">
                                                {{ $masuk > 0 ? '+' . number_format($masuk, 0, ',', '.') : '0' }}
                                            </td>
                                            <td class="text-end fw-semibold {{ $keluar > 0 ? 'text-danger' : 'text-muted' }}">
                                                {{ $keluar > 0 ? '-' . number_format($keluar, 0, ',', '.') : '0' }}
                                            </td>
                                            <td class="text-end fw-bold {{ $sisaStok < 0 ? 'text-danger' : ($sisaStok === 0 ? 'text-warning' : 'text-dark') }}">
                                                {{ number_format($sisaStok, 0, ',', '.') }}
                                            </td>
                                            <td class="text-center">#{{ $ks->idtransaksi ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center text-muted py-3">Belum ada data pada kartu stok.</td>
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
