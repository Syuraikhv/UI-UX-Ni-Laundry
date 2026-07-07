<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('user/landing');
});

Route::get('/user/dashboard', function () {
    return view('user.dashboard');
})->name('user.dashboard');

Route::get('/layanan', function () {
    $layanan = collect([
        (object)[
            'id_layanan' => 'L001',
            'nama_layanan' => 'Reguler (2hari)',
            'harga' => 5000,
            'jenis' => 'Kiloan'
        ],
        (object)[
            'id_layanan' => 'L002',
            'nama_layanan' => 'Kilat(24jam',
            'harga' => 8000,
            'jenis' => 'Kiloan'
        ],
        (object)[
            'id_layanan' => 'L003',
            'nama_layanan' => 'Express(12jam)',
            'harga' => 10000,
            'jenis' => 'Kiloan'
        ],
        (object)[
            'id_layanan' => 'L004',
            'nama_layanan' => 'Express(6jam)',
            'harga' => 21000,
            'jenis' => 'Kiloan'
        ],
        (object)[
            'id_layanan' => 'L005',
            'nama_layanan' => 'Jaket',
            'harga' => 8000,
            'jenis' => 'Satuan'
        ],
        (object)[
            'id_layanan' => 'L006',
            'nama_layanan' => 'Jas',
            'harga' => 20000,
            'jenis' => 'Satuan'
        ],
        (object)[
            'id_layanan' => 'L007',
            'nama_layanan' => 'Almamater',
            'harga' => 10000,
            'jenis' => 'Satuan'
        ],
        (object)[
            'id_layanan' => 'L008',
            'nama_layanan' => 'Kemeja',
            'harga' => 5000,
            'jenis' => 'Satuan'
        ],
        (object)[
            'id_layanan' => 'L009',
            'nama_layanan' => 'Bed Cover',
            'harga' => 25000,
            'jenis' => 'Pakaian Berat'
        ],
        (object)[
            'id_layanan' => 'L010',
            'nama_layanan' => 'Selimut',
            'harga' => 10000,
            'jenis' => 'Pakaian Berat'
        ],
        (object)[
            'id_layanan' => 'L011',
            'nama_layanan' => 'Sprei',
            'harga' => 9000,
            'jenis' => 'Pakaian Berat'
        ],
        (object)[
            'id_layanan' => 'L012',
            'nama_layanan' => 'Bantal',
            'harga' => 15000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L013',
            'nama_layanan' => 'Sepatu Reguler',
            'harga' => 25000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L014',
            'nama_layanan' => 'Sepatu Reguler(Putih)',
            'harga' => 30000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L015',
            'nama_layanan' => 'Sepatu Kilat',
            'harga' => 35000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L016',
            'nama_layanan' => 'Sepatu Kilat(putih)',
            'harga' => 40000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L017',
            'nama_layanan' => 'Boneka Kecil',
            'harga' => 15000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L018',
            'nama_layanan' => 'Boneka Sedang',
            'harga' => 35000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L019',
            'nama_layanan' => 'Boneka Besar',
            'harga' => 50000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L020',
            'nama_layanan' => 'Tas',
            'harga' => 15000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L021',
            'nama_layanan' => 'Tas Carrier',
            'harga' => 35000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L022',
            'nama_layanan' => 'Karpet',
            'harga' => 35000,
            'jenis' => 'Khusus'
        ],
        (object)[
            'id_layanan' => 'L023',
            'nama_layanan' => 'Karpet',
            'harga' => 4000,
            'jenis' => 'Tambahan'
        ],
        (object)[
            'id_layanan' => 'L024',
            'nama_layanan' => 'Setrika',
            'harga' => 4000,
            'jenis' => 'Tambahan'
        ]
    ]);
    return view('user/layanan', compact('layanan'));
});
Route::get('/login', function () {
    return view('auth/login-user');
})->name('login');

// Proses login & logout statis
Route::post('/login', [UserController::class, 'loginProcess'])->name('login.perform');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/riwayat', function () {
    return view('user/riwayat');
})->name('riwayat');

// Halaman profil
Route::get('/profile', [UserController::class, 'profile'])->name('profile');

Route::get('/register', function() { return view('auth.register'); })->name('register');
Route::post('/register', [AuthController::class, 'registerUser']);

Route::get('auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [AuthController::class, 'handleGoogleCallback']);