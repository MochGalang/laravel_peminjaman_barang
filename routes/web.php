<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;

// Controller Auth Template
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\InfoUserController;

// Controller CRUD
use App\Http\Controllers\StokBarangController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;


/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/


// ==============================
// ROUTE UNTUK USER SUDAH LOGIN
// ==============================
Route::group(['middleware' => 'auth'], function () {

	// HOME
	Route::get('/', [HomeController::class, 'home']);

	// DASHBOARD
	Route::get('/dashboard', function () {

		$totalBarang = \App\Models\StokBarang::count();
		$totalPeminjaman = \App\Models\Peminjaman::count();
		$dipinjam = \App\Models\Peminjaman::where('status', 'dipinjam')->count();
		$dikembalikan = \App\Models\Peminjaman::where('status', 'dikembalikan')->count();

		return view('dashboard', compact(
			'totalBarang',
			'totalPeminjaman',
			'dipinjam',
			'dikembalikan'
		));
	})->name('dashboard');

	// PROFILE
	Route::get('/profile', function () {
		return view('profile');
	})->name('profile');

	// USER MANAGEMENT
	Route::get('/user-management', function () {
		return view('laravel-examples/user-management');
	})->name('user-management');


	// =====================================
	// CRUD ROUTE (STOK, PEMINJAMAN, PENGEMBALIAN)
	// =====================================

	Route::resource('stok', StokBarangController::class);
	Route::resource('peminjaman', PeminjamanController::class);
	Route::resource('pengembalian', PengembalianController::class);


	// =====================================
	// LOGOUT + USER PROFILE
	// =====================================

	Route::get('/logout', [SessionsController::class, 'destroy']);

	Route::get('/user-profile', [InfoUserController::class, 'create']);
	Route::post('/user-profile', [InfoUserController::class, 'store']);
});



// ==============================
// ROUTE UNTUK USER BELUM LOGIN
// ==============================
Route::group(['middleware' => 'guest'], function () {

	// REGISTER
	Route::get('/register', [RegisterController::class, 'create']);
	Route::post('/register', [RegisterController::class, 'store']);

	// LOGIN
	Route::get('/login', [SessionsController::class, 'create'])->name('login');
	Route::post('/session', [SessionsController::class, 'store']);

	// FORGOT PASSWORD
	Route::get('/login/forgot-password', [ResetController::class, 'create']);
	Route::post('/forgot-password', [ResetController::class, 'sendEmail']);

	// RESET PASSWORD
	Route::get('/reset-password/{token}', [ResetController::class, 'resetPass'])
		->name('password.reset');

	Route::post('/reset-password', [ChangePasswordController::class, 'changePassword'])
		->name('password.update');
});
