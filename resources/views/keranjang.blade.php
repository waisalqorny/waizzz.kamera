<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Keranjang Belanja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: 600; }
        .cart-img {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        .table thead th {
            vertical-align: middle;
        }
        .table tbody td {
            vertical-align: middle;
        }
        .cart-badge {
            font-size: 0.7rem;
            padding: 3px 6px;
            position: relative;
            top: -8px;
            left: -2px;
        }
        .total-row strong {
            font-size: 1.25rem;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('produk') }}">Toko Kamera</a>
            <div class="d-flex">
                <a href="{{ route('keranjang.lihat') }}" class="btn btn-info me-2"> <i class="bi bi-cart-fill"></i> Keranjang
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
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                @if(empty($keranjang))
                    <div class="text-center p-5">
                        <i class="bi bi-cart-x" style="font-size: 6rem; color: #aaa;"></i>
                        <h2 class="mt-3">Keranjang Anda Kosong</h2>
                        <p class="lead text-muted">Ayo mulai belanja dan temukan kamera impian Anda!</p>
                        <a href="{{ route('produk') }}" class="btn btn-primary btn-lg mt-3">
                            <i class="bi bi-arrow-left"></i> Kembali Belanja
                        </a>
                    </div>

                @else
                    <h2 class="mb-4 fw-bold">Isi Keranjang Belanja</h2>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Foto</th>
                                    <th scope="col">Nama Produk</th>
                                    <th scope="col">Harga Satuan</th>
                                    <th scope="col">Jumlah (Qty)</th>
                                    <th scope="col">Subtotal</th>
                                    <th scope="col">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($keranjang as $id => $item)
                                <tr>
                                    <td>
                                        <img src="{{ asset($item['foto']) }}" alt="{{ $item['nama'] }}" class="cart-img">
                                    </td>
                                    <td><strong>{{ $item['nama'] }}</strong></td>
                                    <td>{{ $item['harga_tampil'] }}</td>
                                    <td>
                                        {{ $item['qty'] }}
                                    </td>
                                    <td>
                                        <strong>Rp {{ number_format($item['harga_raw'] * $item['qty'], 0, ',', '.') }}</strong>
                                    </td>
                                    <td>
                                        <a href="{{ route('keranjang.hapus', $id) }}" class="btn btn-outline-danger btn-sm" title="Hapus item">
                                            <i class="bi bi-trash-fill"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr class="total-row">
                                    <td colspan="4" class="text-end"><strong>Total Harga:</strong></td>
                                    <td colspan="2">
                                        <strong class="text-success h4">Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('produk') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Lanjut Belanja
                        </a>
                        <div>
                            <a href="{{ route('keranjang.kosongkan') }}" class="btn btn-outline-danger me-2">
                                <i class="bi bi-trash"></i> Kosongkan Keranjang
                            </a>
                            <a href="#" class="btn btn-success btn-lg">
                                Lanjut ke Checkout <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    <small class="text-muted d-block text-end mt-2">
                        *Tombol Checkout adalah placeholder untuk pengembangan selanjutnya.
                    </small>
                @endif
                
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>