<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor - ACOUSTICA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-secondary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3 text-white" href="{{ url('/home') }}">
                [♫] ACOUSTICA <small class="fs-6 text-light fw-normal">| Data Vendor</small>
            </a>
        </div>
    </nav>
    <div class="container pb-5">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-secondary text-white fw-bold">Daftar Vendor</div>
            <div class="card-body p-0 bg-white">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama Vendor</th>
                            <th>Kontak</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendor as $v)
                        <tr>
                            <td>{{ $v->idvendor ?? '-' }}</td>
                            <td class="fw-semibold">{{ $v->nama_vendor ?? '-' }}</td>
                            <td>{{ $v->kontak ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data vendor.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">
            <a href="{{ url('/home') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
