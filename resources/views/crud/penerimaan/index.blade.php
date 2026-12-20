<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Penerimaan Barang - ACOUSTICA</title>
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
                    <h2 class="fw-bold text-dark mb-1">Riwayat Penerimaan Barang</h2>
                    <p class="text-muted mb-0">Daftar barang masuk (Inbound) dari vendor pada sistem ACOUSTICA</p>
                </div>
                <a href="{{ url('/penerimaan/create') }}" class="btn btn-dark fw-semibold">+ Input Penerimaan Baru</a>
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
                $listPenerimaan = $rows ?? ($penerimaans ?? ($penerimaan ?? ($data ?? [])));
                $hasRows = is_countable($listPenerimaan) ? count($listPenerimaan) > 0 : !empty($listPenerimaan);
            @endphp

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID Penerimaan</th>
                                    <th>Tanggal Terima</th>
                                    <th>Ref. Pengadaan</th>
                                    <th>Vendor</th>
                                    <th>Penerima (User)</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if ($hasRows)
                                    @foreach ($listPenerimaan as $r)
                                        @php
                                            $idPnr = $r->idpenerimaan ?? ($r->id ?? '');
                                            $tgl = $r->created_at ?? ($r->timestamp ?? '-');
                                            $idPo = $r->idpengadaan ?? '-';
                                            $vendorName = $r->nama_vendor ?? ($r->idvendor ?? '-');
                                            $userName = $r->nama_user ?? ($r->nama_user_penerima ?? ($r->username ?? ($r->iduser ?? '-')));
                                        @endphp
                                        <tr>
                                            <td class="fw-semibold">#{{ $idPnr }}</td>
                                            <td>{{ $tgl }}</td>
                                            <td><span class="badge bg-light text-dark border">PO #{{ $idPo }}</span></td>
                                            <td>{{ $vendorName }}</td>
                                            <td>{{ $userName }}</td>
                                            <td class="text-center text-nowrap">
                                                @if ($idPnr !== '')
                                                    <a href="{{ url('/penerimaan/' . $idPnr) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada data penerimaan.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>

                    @if (is_object($listPenerimaan) && method_exists($listPenerimaan, 'links'))
                        <div class="mt-3">
                            {{ $listPenerimaan->links() }}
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
