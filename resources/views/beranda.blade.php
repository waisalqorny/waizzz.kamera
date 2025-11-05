<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda | Waizzz.kamera</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .navbar-brand {
            font-weight: 600;
        }
        .navbar-dark .btn-outline-light {
            border-color: #f8f9fa;
            color: #f8f9fa;
        }
        .navbar-dark .btn-outline-light:hover {
            background-color: #f8f9fa;
            color: #212529;
        }

        /* --- MODIFIKASI ELEGAN --- */
        .hero-section {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            height: calc(100vh - 56px); /* Full height minus navbar */
            
            /* Ganti background gradient dengan gambar */
            background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url("images/hero_background.jpg");
            background-size: cover;
            background-position: center;
            color: white;
        }
        .hero-content {
            max-width: 650px;
        }
        .hero-content h1 {
            font-size: 4rem; /* Sedikit lebih besar */
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.4); /* Bayangan teks agar lebih jelas */
        }
        .hero-content p {
            font-size: 1.25rem;
            margin-bottom: 30px;
            font-weight: 300; /* Lebih tipis */
        }
        
        /* Modifikasi Tombol */
        .btn-custom-login {
            background-color: transparent;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border: 2px solid white; /* Outline putih */
            border-radius: 5px; /* Sedikit kotak */
            text-decoration: none;
            text-transform: uppercase; /* Huruf besar */
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }
        .btn-custom-login:hover {
            background-color: white;
            color: #000;
            transform: translateY(-2px);
        }
        /* --- AKHIR MODIFIKASI --- */
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}">Waizzz.kamera</a>
            <div class="d-flex">
                <a href="{{ route('login') }}" class="btn btn-outline-light">Login</a>
            </div>
        </div>
    </nav>

    <div class="hero-section">
        <div class="hero-content">
            <h1>Temukan Kamera Terbaik Anda</h1>
            <p class="lead">Solusi terpadu untuk kebutuhan fotografi dan videografi profesional. Silakan login untuk melihat produk kami.</p>
            <a href="{{ route('login') }}" class="btn-custom-login">Mulai Belanja</a>
        </div>
    </div>

</body>
</html>