<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerimaan Barang (Inbound) - ACOUSTICA</title>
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
    $daftarPengadaan = $pengadaans ?? [];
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
                    <h2 class="fw-bold text-dark mb-1">Penerimaan Barang (Inbound)</h2>
                    <p class="text-muted mb-0">Catat barang masuk berdasarkan Purchase Order (PO) vendor pada sistem ACOUSTICA</p>
                </div>
                <a href="{{ url('/penerimaan') }}" class="btn btn-outline-secondary">Kembali</a>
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

            <form method="POST" action="{{ url('/penerimaan/store') }}">
                @csrf

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <label for="select-pengadaan" class="form-label fw-semibold">Pilih Nomor Pengadaan <span class="text-danger">*</span></label>
                        <select name="idpengadaan" id="select-pengadaan" class="form-select" required>
                            <option value="">-- Pilih Pengadaan --</option>
                            @foreach ($daftarPengadaan as $p)
                                @php
                                    $idPo = $p->idpengadaan ?? ($p->id ?? '');
                                    $vendorName = $p->nama_vendor ?? ($p->idvendor ?? '-');
                                    $tglPo = $p->timestamp ?? ($p->created_at ?? '-');
                                    $detailItems = $p->details ?? [];
                                @endphp
                                <option value="{{ $idPo }}" data-details='@json($detailItems)'>
                                    PO #{{ $idPo }} — {{ $vendorName }} ({{ $tglPo }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white py-3 px-4 border-bottom">
                        <h5 class="mb-0 fw-semibold">Daftar Barang yang Dipesan</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Barang</th>
                                        <th class="text-center">Jml Pesan</th>
                                        <th class="text-center">Sdh Terima</th>
                                        <th class="text-center">Sisa</th>
                                        <th class="pe-4" style="width: 180px;">Terima Sekarang</th>
                                    </tr>
                                </thead>
                                <tbody id="items-body">
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Silakan pilih pengadaan di atas.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ url('/penerimaan') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-dark fw-semibold px-4">Simpan Penerimaan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const selectPengadaan = document.getElementById('select-pengadaan');
    const itemsBody = document.getElementById('items-body');

    selectPengadaan.addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        itemsBody.innerHTML = '';

        if (!opt.value) {
            itemsBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Silakan pilih pengadaan di atas.</td></tr>';
            return;
        }

        let details = [];
        try {
            details = JSON.parse(opt.getAttribute('data-details') || '[]');
        } catch (e) {
            details = [];
        }

        if (!Array.isArray(details) || details.length === 0) {
            itemsBody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Tidak ada data barang pada PO ini.</td></tr>';
            return;
        }

        details.forEach((item, index) => {
            const idBrg = item.idbarang ?? item.barang_idbarang ?? '';
            const namaBrg = item.nama_barang ?? item.nama ?? ('Barang #' + idBrg);
            const qtyPesan = Number(item.qty_pesan ?? item.jumlah ?? 0);
            const qtySudah = Number(item.qty_sudah_terima ?? item.sudah_terima ?? 0);
            const sisa = Math.max(0, qtyPesan - qtySudah);
            const isCompleted = sisa <= 0;

            const rowClass = isCompleted ? 'table-success' : '';
            const disabledAttr = isCompleted ? 'disabled' : '';
            const sisaBadge = isCompleted
                ? `<span class="badge bg-success">0 (Selesai)</span>`
                : `<span class="badge bg-warning text-dark">${sisa}</span>`;

            const row = `
                <tr class="${rowClass}">
                    <td class="ps-4">
                        <span class="fw-semibold">${namaBrg}</span>
                        <input type="hidden" name="items[${index}][idbarang]" value="${idBrg}" ${disabledAttr}>
                    </td>
                    <td class="text-center">${qtyPesan}</td>
                    <td class="text-center">${qtySudah}</td>
                    <td class="text-center">${sisaBadge}</td>
                    <td class="pe-4">
                        <input type="number"
                               name="items[${index}][jumlah_terima]"
                               value="${isCompleted ? 0 : ''}"
                               min="0"
                               max="${sisa}"
                               class="form-control form-control-sm"
                               ${disabledAttr}
                               placeholder="Max: ${sisa}">
                    </td>
                </tr>
            `;
            itemsBody.insertAdjacentHTML('beforeend', row);
        });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
