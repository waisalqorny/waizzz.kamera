<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// Halaman Beranda
Route::get('/', function () {
    return view('beranda');
})->name('beranda');

// Halaman Login
Route::get('/login', function () {
    return view('login');
})->name('login');

// Proses Login
Route::post('/login', function (Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    if ($username === 'waizzz.kamera' && $password === '050406') {
        return redirect()->route('produk');
    } else {
        return back()->with('error', 'Username atau Password salah!');
    }
})->name('login.process');

/*
|--------------------------------------------------------------------------
| DATA PRODUK & RUTE PRODUK
|--------------------------------------------------------------------------
|
| Kita definisikan data produk di satu tempat agar bisa diakses oleh
| rute Produk, Detail, dan Keranjang.
|
*/

function getProdukKamera() {
    return [
        1 => ['nama' => 'Canon EOS 90D DSLR', 'harga' => 'Rp 18.500.000', 'harga_raw' => 18500000, 'foto' => 'images/kamera_canon_90d.jpg', 'deskripsi' => 'Kamera DSLR high-performance dengan sensor APS-C 32.5MP, ideal untuk satwa liar dan olahraga.'],
        2 => ['nama' => 'Sony Alpha a7 IV', 'harga' => 'Rp 35.000.000', 'harga_raw' => 35000000, 'foto' => 'images/kamera_sony_a7iv.jpg', 'deskripsi' => 'Mirrorless full-frame hybrid dengan sensor 33MP, video 4K 60p, dan autofocus superior.'],
        3 => ['nama' => 'Fujifilm X-T5', 'harga' => 'Rp 27.000.000', 'harga_raw' => 27000000, 'foto' => 'images/kamera_fuji_xt5.jpg', 'deskripsi' => 'Kamera mirrorless APS-C dengan sensor 40MP, body retro, dan stabilisasi gambar (IBIS).'],
        4 => ['nama' => 'GoPro HERO12 Black', 'harga' => 'Rp 6.800.000', 'harga_raw' => 6800000, 'foto' => 'images/kamera_gopro_12.jpg', 'deskripsi' => 'Action camera terbaru dengan video 5.3K60, HyperSmooth 6.0, dan daya tahan baterai lebih lama.'],
        5 => ['nama' => 'Sony ZV-E10', 'harga' => 'Rp 10.500.000', 'harga_raw' => 10500000, 'foto' => 'images/kamera_sony_zve10.jpg', 'deskripsi' => 'Kamera vlogging mirrorless dengan lensa interchangeable, sensor APS-C, dan Product Showcase feature.'],
        6 => ['nama' => 'DJI Mini 3 Pro', 'harga' => 'Rp 12.000.000', 'harga_raw' => 12000000, 'foto' => 'images/kamera_dji_mini3.jpg', 'deskripsi' => 'Drone ringan (<249g) dengan sensor 1/1.3-inch, video 4K/60fps, dan sensor penghindar rintangan 3-arah.'],
    ];
}

// Halaman Produk Penjualan
Route::get('/produk', function () {
    $produk = getProdukKamera();
    // Kita ubah array asosiatif menjadi array biasa untuk di-looping di view
    $produk_list = array_map(function($item, $id) {
        $item['id'] = $id;
        return $item;
    }, $produk, array_keys($produk));
    
    return view('produk', ['produk' => $produk_list]);
})->name('produk');

// Halaman Detail Pembelian
Route::get('/produk/{id}', function ($id) {
    $produk = getProdukKamera();

    if (!array_key_exists($id, $produk)) {
        abort(404, 'Produk tidak ditemukan');
    }
    $detail = $produk[$id];
    // Kirim juga ID-nya ke view
    return view('detail', compact('detail', 'id'));
})->name('produk.detail');

// Logout
Route::get('/logout', function () {
    // Hapus session keranjang saat logout
    session()->forget('keranjang');
    return redirect()->route('beranda');
})->name('logout');


/*
|--------------------------------------------------------------------------
| RUTE FITUR KERANJANG (CART)
|--------------------------------------------------------------------------
*/

// 1. Rute untuk menambah produk ke keranjang
Route::post('/keranjang/tambah/{id}', function (Request $request, $id) {
    $produk_all = getProdukKamera();

    // Pastikan produk ada
    if (!isset($produk_all[$id])) {
        return redirect()->back()->with('error', 'Produk tidak ditemukan!');
    }

    $detailProduk = $produk_all[$id];
    $keranjang = session()->get('keranjang', []);

    // Cek jika produk sudah ada di keranjang, tambah qty
    if (isset($keranjang[$id])) {
        $keranjang[$id]['qty']++;
    } else {
        // Jika belum ada, tambahkan ke keranjang
        $keranjang[$id] = [
            'nama' => $detailProduk['nama'],
            'harga_raw' => $detailProduk['harga_raw'],
            'harga_tampil' => $detailProduk['harga'],
            'foto' => $detailProduk['foto'],
            'qty' => 1
        ];
    }

    // Simpan kembali ke session
    session()->put('keranjang', $keranjang);

    return redirect()->route('keranjang.lihat')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
})->name('keranjang.tambah');

// 2. Rute untuk menampilkan halaman keranjang
Route::get('/keranjang', function () {
    $keranjang = session()->get('keranjang', []);
    
    $totalHarga = 0;
    foreach ($keranjang as $item) {
        $totalHarga += $item['harga_raw'] * $item['qty'];
    }

    return view('keranjang', compact('keranjang', 'totalHarga'));
})->name('keranjang.lihat');

// 3. Rute untuk menghapus item dari keranjang
Route::get('/keranjang/hapus/{id}', function ($id) {
    $keranjang = session()->get('keranjang', []);
    
    if (isset($keranjang[$id])) {
        unset($keranjang[$id]); // Hapus item dari array
        session()->put('keranjang', $keranjang); // Update session
    }
    
    return redirect()->route('keranjang.lihat')->with('success', 'Produk dihapus dari keranjang.');
})->name('keranjang.hapus');

// 4. Rute untuk mengosongkan keranjang
Route::get('/keranjang/kosongkan', function () {
    session()->forget('keranjang'); // Hapus semua data keranjang
    return redirect()->route('keranjang.lihat')->with('success', 'Keranjang berhasil dikosongkan.');
})->name('keranjang.kosongkan');