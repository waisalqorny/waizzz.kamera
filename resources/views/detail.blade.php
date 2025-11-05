<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Pembelian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: 600; }
        .detail-container {
            background: #ffffff; padding: 30px;
            border-radius: 15px; box-shadow: 0 8px 16px rgba(0,0,0,0.05);
        }
        .detail-img {
            border-radius: 10px; box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        .btn-confirm {
            background-color: #0d6efd; /* Biru */
            color: white; font-weight: 600;
            padding: 12px 30px; border: none;
            transition: all 0.3s ease;
        }
        .btn-confirm:hover { background-color: #0b5ed7; transform: translateY(-2px); }
        .btn-back { font-weight: 600; padding: 12px 30px; }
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
            <a class="navbar-brand" href="{{ route('produk') }}">Toko Kamera</a>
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
        <div class="row detail-container align-items-center">
            <div class="col-md-5">
                <img src="{{ asset($detail['foto']) }}" alt="{{ $detail['nama'] }}" class="img-fluid detail-img">
            </div>
            <div class="col-md-7">
                <h2 class="display-5 fw-bold">{{ $detail['nama'] }}</h2>
                <h4 class="text-success display-6 my-3">{{ $detail['harga'] }}</h4>
                <p class="mt-3 fs-5 text-muted">{{ $detail['deskripsi'] }}</p>
                
                <div class="mt-4">
                    <form action="{{ route('keranjang.tambah', $id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-confirm me-2">
                            <i class="bi bi-cart-plus-fill"></i> Tambahkan ke Keranjang
                        </button>
                    </form>
                    <a href="{{ route('produk') }}" class="btn btn-outline-secondary btn-back">
                        Kembali ke Produk
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>