<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Vendor - ACOUSTICA</title>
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
                        <a class="nav-link active" href="{{ url('/vendor') }}">Vendor</a>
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
                    <h2 class="fw-bold text-dark mb-1">Data Vendor</h2>
                    <p class="text-muted mb-0">Daftar pemasok alat musik dan perlengkapan pada sistem ACOUSTICA</p>
                </div>
                <a href="{{ url('/vendor/create') }}" class="btn btn-dark fw-semibold">+ Tambah Vendor</a>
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

            @php
                $listVendor = $rows ?? ($vendors ?? ($vendor ?? ($data ?? [])));
            @endphp

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Nama Vendor</th>
                                    <th>Badan Hukum</th>
                                    <th>Kontak / Telepon</th>
                                    <th>Alamat</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($listVendor as $item)
                                    @php
                                        $id = $item->idvendor ?? ($item->id ?? '');
                                        $namaVendor = $item->nama_vendor ?? ($item->nama ?? '-');
                                        $badanHukum = $item->badan_hukum ?? ($item->jenis_usaha ?? '-');
                                        $kontak = $item->no_telp ?? ($item->telepon ?? ($item->kontak ?? '-'));
                                        $alamat = $item->alamat ?? '-';
                                        $st = (string) ($item->status ?? '1');
                                        $isAktif = in_array(strtolower($st), ['1', 'aktif', 'active', 'a']);
                                    @endphp
                                    <tr>
                                        <td>{{ $id }}</td>
                                        <td class="fw-semibold">{{ $namaVendor }}</td>
                                        <td>{{ $badanHukum }}</td>
                                        <td>{{ $kontak }}</td>
                                        <td>{{ $alamat }}</td>
                                        <td>
                                            <span class="badge {{ $isAktif ? 'bg-success' : 'bg-secondary' }}">
                                                {{ $isAktif ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="text-center text-nowrap">
                                            @if ($id !== '')
                                                <a href="{{ url('/vendor/' . $id . '/edit') }}" class="btn btn-sm btn-outline-dark">Edit</a>
                                                <form action="{{ url('/vendor/' . $id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus vendor ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada data vendor.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if (is_object($listVendor) && method_exists($listVendor, 'links'))
                        <div class="mt-3">
                            {{ $listVendor->links() }}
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
