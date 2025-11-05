<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Produk Penjualan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        body {
            /* 1. Mengganti background jadi gelap */
            background-color: #121212; 
        }
        
        .navbar-brand { font-weight: 600; }

        /* 2. Membuat judul "Daftar Produk Kami" jadi putih */
        .display-5 {
            color: #f0f0f0;
        }

        .product-card {
            border: none;
            /* Hapus background putih dari container card */
            background-color: transparent; 
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        /* Kita biarkan gambar tetap normal */
        .product-card .card-img-top {
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            height: 220px;
            object-fit: cover;
        }

        /* 3. Menerapkan efek "Kaca" (Glassmorphism) ke card-body */
        .product-card .card-body {
            background-color: rgba(255, 255, 255, 0.05); /* Latar belakang kaca transparan */
            backdrop-filter: blur(10px); /* Efek blur pada background di belakangnya */
            -webkit-backdrop-filter: blur(10px); /* Untuk browser Safari */
            border: 1px solid rgba(255, 255, 255, 0.15); /* Garis tepi kaca */

            /* Sesuaikan radius agar pas dengan gambar */
            border-top: none;
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;

            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 180px;
            transition: all 0.3s ease;
        }

        /* 4. Efek hover pada kaca */
        .product-card:hover .card-body {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.25);
        }
        .product-card:hover {
            transform: translateY(-5px);
        }

        /* 5. Mengubah warna teks di dalam card */
        .product-card .card-title {
            color: #ffffff; /* Judul produk jadi putih */
        }
        /* Harga (text-success) akan tetap hijau, yang terlihat bagus di background gelap */

        .btn-buy {
            background-color: #007BFF;
            border-color: #007BFF;
            color: white;
            font-weight: 600;
            border-radius: 0; /* Tombol kotak (dari request sebelumnya) */
            padding: 8px 20px;
        }
        .btn-buy:hover { background-color: #0056b3; border-color: #0056b3; color: white; }

        .cart-badge {
            font-size: 0.7rem;
            padding: 3px 6px;
            position: relative;
            top: -8px;
            left: -2px;
        }
    </style>
    </head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('beranda') }}">Toko Kamera</a>
            <div class="d-flex">
                <a href="{{ route('keranjang.lihat') }}" class="btn btn-outline-info me-2">
                    <i class="bi bi-cart-fill"></i> Keranjang
                    @php $jumlahItem = count(session('keranjang', [])); @endphp
                    @if($jumlahItem > 0)
                        <span class="badge bg-danger rounded-pill cart-badge">{{ $jumlahItem }}</span>
                    @endif
                </a>
                <a href="{{ route('logout') }}" class="btn btn-outline-light">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h2 class="text-center mb-4 display-5 fw-bold">Daftar Produk Kami</h2>
        <div class="row">
            @foreach($produk as $item)
            <div class="col-md-4 col-lg-4 mb-4">
                <div class="card product-card h-100"> 
                    <img src="{{ asset($item['foto']) }}" class="card-img-top" alt="{{ $item['nama'] }}">
                    <div class="card-body text-center">
                        <div>
                            <h5 class="card-title fw-bold">{{ $item['nama'] }}</h5>
                            <p class="card-text text-success fs-5 fw-light">{{ $item['harga'] }}</p>
                        </div>
                        <a href="{{ route('produk.detail', $item['id']) }}" class="btn btn-buy mt-2">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</body>
</html>