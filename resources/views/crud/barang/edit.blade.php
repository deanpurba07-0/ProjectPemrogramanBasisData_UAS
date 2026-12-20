<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - ACOUSTICA</title>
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
    $item = $barang ?? ($item ?? (object) []);
    $id = $item->idbarang ?? ($item->id ?? '');
    $namaVal = old('nama', $item->nama ?? ($item->nama_barang ?? ''));
    $jenisVal = old('jenis', $item->jenis ?? '');
    $satuanVal = old('idsatuan', $item->idsatuan ?? '');
    $hargaVal = old('harga', $item->harga ?? 0);
    $stokVal = old('stok', $item->stok ?? 0);
    $statusVal = (string) old('status', $item->status ?? '1');
    $daftarSatuan = $satuans ?? ($satuan ?? []);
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
                    <h2 class="fw-bold text-dark mb-1">Edit Barang</h2>
                    <p class="text-muted mb-0">Perbarui data barang #{{ $id }}</p>
                </div>
                <a href="{{ url('/barang') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <form action="{{ url('/barang/' . $id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama Barang</label>
                            <input type="text" id="nama" name="nama" class="form-control"
                                   value="{{ $namaVal }}" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="jenis" class="form-label fw-semibold">Jenis</label>
                                <input type="text" id="jenis" name="jenis" class="form-control"
                                       value="{{ $jenisVal }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="idsatuan" class="form-label fw-semibold">Satuan</label>
                                @if (!empty($daftarSatuan) && count($daftarSatuan) > 0)
                                    <select id="idsatuan" name="idsatuan" class="form-select" required>
                                        <option value="">-- Pilih Satuan --</option>
                                        @foreach ($daftarSatuan as $s)
                                            @php
                                                $sid = $s->idsatuan ?? ($s->id ?? '');
                                                $slabel = $s->nama_satuan ?? ($s->nama ?? $sid);
                                            @endphp
                                            <option value="{{ $sid }}" {{ (string) $satuanVal === (string) $sid ? 'selected' : '' }}>
                                                {{ $slabel }}
                                            </option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="number" id="idsatuan" name="idsatuan" class="form-control"
                                           value="{{ $satuanVal }}" required>
                                @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="harga" class="form-label fw-semibold">Harga</label>
                                <input type="number" id="harga" name="harga" class="form-control"
                                       value="{{ $hargaVal }}" min="0" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="stok" class="form-label fw-semibold">Stok</label>
                                <input type="number" id="stok" name="stok" class="form-control"
                                       value="{{ $stokVal }}" min="0" required>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="status" class="form-label fw-semibold">Status</label>
                                <select id="status" name="status" class="form-select">
                                    <option value="1" {{ in_array(strtolower($statusVal), ['1', 'aktif', 'active']) ? 'selected' : '' }}>Aktif (1)</option>
                                    <option value="0" {{ in_array(strtolower($statusVal), ['0', 'nonaktif', 'inactive']) ? 'selected' : '' }}>Nonaktif (0)</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <a href="{{ url('/barang') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-dark fw-semibold">Update Barang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
