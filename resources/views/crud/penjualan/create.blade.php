<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi Penjualan Baru (Kasir) - ACOUSTICA</title>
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
    $daftarBarang = $barangs ?? [];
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
        <div class="col-md-9 col-lg-10 p-4 ms-auto">
            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Transaksi Penjualan Baru (Kasir)</h2>
                    <p class="text-muted mb-0">Catat transaksi penjualan barang pada sistem POS ACOUSTICA</p>
                </div>
                <a href="{{ url('/penjualan') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error:</strong> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ url('/penjualan/store') }}">
                @csrf

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-semibold">Keranjang Belanja</h5>
                        <button type="button" onclick="addItem()" class="btn btn-sm btn-dark">+ Tambah Barang</button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" style="width: 40%;">Barang</th>
                                        <th class="text-center" style="width: 15%;">Stok</th>
                                        <th class="text-end" style="width: 20%;">Harga</th>
                                        <th style="width: 15%;">Qty</th>
                                        <th class="text-center pe-4" style="width: 10%;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="cart-body"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ url('/penjualan') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-dark fw-semibold px-4">Simpan Transaksi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const barangData = @json($daftarBarang);

    function addItem() {
        const index = document.querySelectorAll('.item-row').length;
        const tr = document.createElement('tr');
        tr.classList.add('item-row');

        let options = '<option value="">-- Pilih Barang --</option>';
        if (Array.isArray(barangData)) {
            barangData.forEach(b => {
                const idBrg = b.idbarang ?? b.id ?? '';
                const namaBrg = b.nama ?? b.nama_barang ?? ('Barang #' + idBrg);
                const stok = Number(b.stok_saat_ini ?? b.stok ?? b.stock ?? 0);
                const harga = Number(b.harga_jual ?? b.harga ?? 0);
                const disabled = stok <= 0 ? 'disabled' : '';
                const label = namaBrg + (stok <= 0 ? ' (Habis)' : ` (Stok: ${stok})`);
                options += `<option value="${idBrg}" data-harga="${harga}" data-stok="${stok}" ${disabled}>${label}</option>`;
            });
        }

        tr.innerHTML = `
            <td class="ps-4">
                <select name="items[${index}][idbarang]" onchange="updateInfo(this)" class="form-select form-select-sm" required>
                    ${options}
                </select>
            </td>
            <td class="text-center">
                <span class="stok-info badge bg-light text-dark border">-</span>
            </td>
            <td class="text-end">
                <span class="harga-info fw-semibold">Rp 0</span>
            </td>
            <td>
                <input type="number" name="items[${index}][jumlah]" min="1" value="1" class="form-control form-control-sm" required>
            </td>
            <td class="text-center pe-4">
                <button type="button" onclick="this.closest('tr').remove()" class="btn btn-sm btn-outline-danger">Hapus</button>
            </td>
        `;

        document.getElementById('cart-body').appendChild(tr);
    }

    function updateInfo(select) {
        const row = select.closest('tr');
        const opt = select.options[select.selectedIndex];
        const stok = Number(opt.getAttribute('data-stok') || 0);
        const harga = Number(opt.getAttribute('data-harga') || 0);

        const stokEl = row.querySelector('.stok-info');
        stokEl.innerText = stok;
        stokEl.className = 'stok-info badge ' + (stok <= 0 ? 'bg-danger' : (stok < 5 ? 'bg-warning text-dark' : 'bg-success'));

        row.querySelector('.harga-info').innerText = 'Rp ' + harga.toLocaleString('id-ID');

        const qtyInput = row.querySelector('input[type="number"]');
        if (stok > 0) {
            qtyInput.max = stok;
            if (Number(qtyInput.value) > stok) {
                qtyInput.value = stok;
            }
        } else {
            qtyInput.removeAttribute('max');
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        addItem();
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
