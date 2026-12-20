<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - ACOUSTICA</title>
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
    $item = $user ?? ($item ?? ($row ?? (object) []));
    $id = $item->iduser ?? ($item->id ?? '');
    $usernameVal = old('username', $item->username ?? ($item->nama ?? ($item->name ?? '')));
    $emailVal = old('email', $item->email ?? '');
    $roleVal = old('idrole', $item->idrole ?? ($item->role_id ?? ''));
    $statusVal = (string) old('status', $item->status ?? '1');
    $isAktif = in_array(strtolower($statusVal), ['1', 'a', 'aktif', 'active']);
    $daftarRole = $roles ?? ($role ?? []);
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
                        <a class="nav-link active" href="{{ url('/user') }}">Pengguna (User)</a>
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
                    <h2 class="fw-bold text-dark mb-1">Edit User</h2>
                    <p class="text-muted mb-0">Perbarui data pengguna #{{ $id }}</p>
                </div>
                <a href="{{ url('/user') }}" class="btn btn-outline-secondary">Kembali</a>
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
                    <form action="{{ url('/user/' . $id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="username" class="form-label fw-semibold">Username</label>
                                <input type="text" id="username" name="username" class="form-control"
                                       value="{{ $usernameVal }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input type="email" id="email" name="email" class="form-control"
                                       value="{{ $emailVal }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label fw-semibold">Password Baru <span class="text-muted fw-normal">(opsional)</span></label>
                                <input type="password" id="password" name="password" class="form-control"
                                       placeholder="Kosongkan jika tidak ingin mengubah password">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="idrole" class="form-label fw-semibold">Role</label>
                                <select id="idrole" name="idrole" class="form-select" required>
                                    <option value="">-- Pilih Role --</option>
                                    @foreach ($daftarRole as $r)
                                        @php
                                            $rid = $r->idrole ?? ($r->id ?? '');
                                            $rname = $r->nama_role ?? ($r->nama ?? 'Role #' . $rid);
                                        @endphp
                                        <option value="{{ $rid }}" {{ (string) $roleVal === (string) $rid ? 'selected' : '' }}>
                                            {{ $rname }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label fw-semibold">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="1" {{ $isAktif ? 'selected' : '' }}>Aktif (1)</option>
                                <option value="0" {{ !$isAktif ? 'selected' : '' }}>Nonaktif (0)</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <a href="{{ url('/user') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-dark fw-semibold">Update User</button>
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
