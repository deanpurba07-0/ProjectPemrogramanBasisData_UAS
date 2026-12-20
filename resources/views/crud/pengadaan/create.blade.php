<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Purchase Order (PO) - ACOUSTICA</title>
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
    $daftarVendor = $vendors ?? [];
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
                        <a class="nav-link active" href="{{ url('/pengadaan') }}">Pengadaan</a>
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
                    <h2 class="fw-bold text-dark mb-1">Buat Purchase Order (PO)</h2>
                    <p class="text-muted mb-0">Pesan alat musik dan perlengkapan ke vendor untuk stok gudang ACOUSTICA</p>
                </div>
                <a href="{{ url('/pengadaan') }}" class="btn btn-outline-secondary">Kembali</a>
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

            <form method="POST" action="{{ url('/pengadaan/store') }}">
                @csrf

                <!-- Bagian Vendor -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <label for="vendor_id" class="form-label fw-semibold">Pilih Vendor <span class="text-danger">*</span></label>
                        <select id="vendor_id" name="vendor_id" class="form-select" required>
                            <option value="">-- Pilih Vendor --</option>
                            @foreach ($daftarVendor as $v)
                                @php
                                    $vid = $v->idvendor ?? ($v->id ?? '');
                                    $vname = $v->nama_vendor ?? ($v->nama ?? 'Vendor #' . $vid);
                                @endphp
                                <option value="{{ $vid }}" {{ (string) old('vendor_id') === (string) $vid ? 'selected' : '' }}>
                                    {{ $vname }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Bagian Item Barang -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h5 class="mb-0 fw-semibold">Daftar Barang</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" style="width: 38%;">Nama Barang</th>
                                        <th style="width: 22%;">Harga Beli (Rp)</th>
                                        <th style="width: 15%;">Qty</th>
                                        <th style="width: 18%;">Subtotal</th>
                                        <th class="pe-3 text-center" style="width: 7%;"></th>
                                    </tr>
                                </thead>
                                <tbody id="cart-body">
                                    {{-- Baris Item muncul via JS --}}
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="ps-4 py-3">
                                            <button type="button" onclick="addItem()" class="btn btn-sm btn-success fw-semibold">
                                                + Tambah Baris
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="table-light border-top">
                                        <td colspan="3" class="text-end fw-bold py-3">
                                            Estimasi Total (+ PPN 11%):
                                        </td>
                                        <td colspan="2" class="fw-bold text-danger fs-6 py-3">
                                            <span id="grand-total">Rp 0</span>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ url('/pengadaan') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-dark fw-semibold px-4">Simpan Pengadaan</button>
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
        barangData.forEach(b => {
            const idBrg = b.idbarang ?? b.id ?? '';
            const namaBrg = b.nama ?? b.nama_barang ?? '';
            const hargaBrg = b.harga ?? b.harga_satuan ?? 0;
            options += `<option value="${idBrg}" data-harga="${hargaBrg}">${namaBrg}</option>`;
        });

        tr.innerHTML = `
            <td class="ps-4">
                <select name="items[${index}][idbarang]" onchange="setPrice(this)" class="form-select" required>
                    ${options}
                </select>
            </td>
            <td>
                <input type="number" name="items[${index}][harga_satuan]" class="form-control price-input" oninput="calcTotal()" placeholder="0" min="0" required>
            </td>
            <td>
                <input type="number" name="items[${index}][jumlah]" class="form-control qty-input" min="1" value="1" oninput="calcTotal()" required>
            </td>
            <td>
                <span class="subtotal-display fw-semibold text-dark">Rp 0</span>
            </td>
            <td class="pe-3 text-center">
                <button type="button" onclick="removeItem(this)" class="btn btn-sm btn-outline-danger">✕</button>
            </td>
        `;

        document.getElementById('cart-body').appendChild(tr);
    }

    function setPrice(select) {
        const row = select.closest('tr');
        const opt = select.options[select.selectedIndex];
        const harga = opt.getAttribute('data-harga') || 0;
        const inputHarga = row.querySelector('.price-input');

        if (inputHarga.value === "" || Number(inputHarga.value) === 0) {
            inputHarga.value = harga;
        }
        calcTotal();
    }

    function calcTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const price = parseFloat(row.querySelector('.price-input').value) || 0;
            const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
            const sub = price * qty;
            row.querySelector('.subtotal-display').innerText = 'Rp ' + sub.toLocaleString('id-ID');
            total += sub;
        });

        const ppn = total * 0.11;
        const grand = total + ppn;

        document.getElementById('grand-total').innerText = 'Rp ' + grand.toLocaleString('id-ID');
    }

    function removeItem(btn) {
        btn.closest('tr').remove();
        calcTotal();
    }

    window.addEventListener('DOMContentLoaded', addItem);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
