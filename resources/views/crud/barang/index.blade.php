<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Barang - ACOUSTICA</title>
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
                        <a class="nav-link active" href="{{ url('/barang') }}">Barang</a>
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
                    <h2 class="fw-bold text-dark mb-1">Data Barang</h2>
                    <p class="text-muted mb-0">
                        Daftar inventaris alat musik pada sistem ACOUSTICA
                        @if (isset($totalBarangFn))
                            - Total Barang (Function): <strong>{{ $totalBarangFn }}</strong>
                        @endif
                        @if (isset($marginPersen))
                            - Margin Aktif: <strong>{{ rtrim(rtrim(number_format((float) $marginPersen, 2, '.', ''), '0'), '.') }}%</strong>
                        @endif
                    </p>
                </div>
                <a href="{{ url('/barang/create') }}" class="btn btn-dark fw-semibold">+ Tambah Barang</a>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form method="GET" action="{{ url('/barang') }}" class="row g-2 align-items-center mb-3">
                        <div class="col-auto">
                            <label for="status" class="col-form-label fw-semibold small">Filter Status:</label>
                        </div>
                        <div class="col-auto">
                            @php $curStatus = $status ?? 'all'; @endphp
                            <select name="status" id="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="all" {{ $curStatus === 'all' ? 'selected' : '' }}>Semua Status</option>
                                <option value="1" {{ (string) $curStatus === '1' ? 'selected' : '' }}>Aktif (1)</option>
                                <option value="0" {{ (string) $curStatus === '0' ? 'selected' : '' }}>Nonaktif (0)</option>
                            </select>
                        </div>
                    </form>

                    @php $activeMargin = (float) ($marginPersen ?? 0); @endphp

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Barang</th>
                                    <th>Satuan</th>
                                    <th class="text-center">Harga Beli</th>
                                    <th class="text-center">Harga Jual</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows ?? [] as $item)
                                    @php
                                        $id = $item->idbarang ?? '';
                                        $nama = $item->nama ?? '-';
                                        $satuanLabel = $item->nama_satuan ?? ($item->idsatuan ?? '-');
                                        $hargaBeli = (float) ($item->harga_beli ?? ($item->harga ?? 0));
                                        $hargaJual = isset($item->harga_jual)
                                            ? (float) $item->harga_jual
                                            : round($hargaBeli + ($hargaBeli * ($activeMargin / 100)));
                                        $st = (string) ($item->status ?? '0');
                                    @endphp
                                    <tr>
                                        <td>{{ $id }}</td>
                                        <td class="fw-semibold">{{ $nama }}</td>
                                        <td>{{ $satuanLabel }}</td>
                                        <td class="text-center">Rp {{ number_format($hargaBeli, 0, ',', '.') }}</td>
                                        <td class="text-center fw-semibold">Rp {{ number_format($hargaJual, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge {{ $st === '1' ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $st === '1' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            @if ($id !== '')
                                                <a href="{{ url('/barang/' . $id . '/edit') }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                                <form action="{{ url('/barang/' . $id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus barang ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada data barang.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if (isset($rows) && method_exists($rows, 'links'))
                        <div class="mt-3">
                            {{ $rows->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
