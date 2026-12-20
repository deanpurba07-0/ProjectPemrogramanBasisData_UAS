<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACOUSTICA - Store Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa; /* Background putih bersih */
            color: #333333;
        }
        .hero-card {
            background-color: #e9ecef; /* Kotak abu-abu muda elegan */
            border: 1px solid #dee2e6;
            border-radius: 16px;
            padding: 40px 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }
        .btn-monochrome {
            background-color: #212529; /* Tombol abu-abu gelap / hitam */
            color: #ffffff;
            border: none;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
        }
        .btn-monochrome:hover {
            background-color: #343a40;
            color: #ffffff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="container" style="max-width: 480px;">
        <!-- Kotak Abu-abu Elegan -->
        <div class="hero-card text-center">

            <!-- Ikon Musik Modern (SVG Clean) -->
            <div class="mb-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="#212529" class="bi bi-music-note-beamed" viewBox="0 0 16 16">
                    <path d="M6 13c0 1.105-1.12 2-2.5 2S1 14.105 1 13s1.12-2 2.5-2 2.5.895 2.5 2zm9-2c0 1.105-1.12 2-2.5 2s-2.5-.895-2.5-2 1.12-2 2.5-2 2.5.895 2.5 2z"/>
                    <path fill-rule="evenodd" d="M14 11V2h1v9h-1zM6 3v10H5V3h1z"/>
                    <path d="M5 2.905a1 1 0 0 1 .9-.995l8-.8a1 1 0 0 1 1.1.996V3L5 4V2.905z"/>
                </svg>
            </div>

            <h1 class="display-5 fw-bold mb-4 tracking-wide" style="color: #212529;">ACOUSTICA</h1>

            <a href="{{ url('/login') }}" class="btn btn-monochrome btn-lg w-100 py-3 shadow-sm rounded-pill">
                Login
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
