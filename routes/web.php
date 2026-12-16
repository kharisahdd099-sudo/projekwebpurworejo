<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SubkategoriController;
use App\Http\Controllers\KontenController;
use App\Http\Controllers\PromotorController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PromotorDetailController;
use App\Http\Controllers\Webpromotor\BarangJasaController as WebpromotorBarangJasaController;
use App\Http\Controllers\Webpromotor\DashboardController as WebpromotorDashboardController;
use App\Http\Controllers\Webpromotor\HargaKomoditasController as WebpromotorHargaKomoditasController;
use App\Http\Controllers\Webpromotor\JdihnController as WebpromotorJdihnController;
use App\Http\Controllers\Webpromotor\KepegawaianController as WebpromotorKepegawaianController;
use App\Http\Controllers\Webpromotor\KependudukanController as WebpromotorKependudukanController;
use App\Http\Controllers\Webpromotor\KeuanganController as WebpromotorKeuanganController;
use App\Http\Controllers\Webpromotor\PengaduanController as WebpromotorPengaduanController;
use App\Http\Controllers\Webpromotor\PerijinanController as WebpromotorPerijinanController;
use App\Http\Controllers\Webpromotor\PpdbController as WebpromotorPpdbController;
use App\Http\Controllers\Webpromotor\RealisasiAnggaranController as WebpromotorRealisasiAnggaranController;
use App\Http\Controllers\Webpromotor\StatistikController as WebpromotorStatistikController;
use App\Http\Controllers\Webpromotor\SuratElektronikController as WebpromotorSuratElektronikController;

use App\Http\Middleware\AdminOnly;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');


/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/

Route::get('/register', [RegisterController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.process');


/*
|--------------------------------------------------------------------------
| PREVIEW KONTEN (LANGSUNG KE PROMOTOR TANPA LOGIN ADMIN LAGI)
|--------------------------------------------------------------------------
*/

Route::get('/konten/{konten}/preview', [KontenController::class, 'preview'])
    ->whereNumber('konten')
    ->name('konten.preview');

Route::get('/admin/previewkonten/{id}', [KontenController::class, 'preview'])
    ->whereNumber('id')
    ->name('admin.previewkonten');

Route::get('/kontendata/fetch-api/{id}', [KontenController::class, 'fetchKontendata'])
    ->whereNumber('id')
    ->name('kontendata.fetch_api');


/*
|--------------------------------------------------------------------------
| HALAMAN SETELAH LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | MENU YANG BISA DIAKSES PEGAWAI DAN ADMIN
    |--------------------------------------------------------------------------
    */

    // PENGGUNA
    Route::get('/pengguna', [PenggunaController::class, 'index'])
        ->name('pengguna.index');


    // KATEGORI
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori/{pengguna}', [KategoriController::class, 'show'])
        ->whereNumber('pengguna')
        ->name('kategori.show');


    // SUBKATEGORI
    Route::get('/subkategori', [SubkategoriController::class, 'index'])
        ->name('subkategori.index');

    Route::get('/subkategori/{kategori}', [SubkategoriController::class, 'show'])
        ->whereNumber('kategori')
        ->name('subkategori.show');


    // KONTEN
    Route::get('/konten', [KontenController::class, 'index'])
        ->name('konten.index');

    Route::get('/konten/{subkategori}', [KontenController::class, 'show'])
        ->whereNumber('subkategori')
        ->name('konten.show');

    // DETAIL KONTEN (KONTEN DATA)
    Route::get('/kontendata/{konten}', [KontenController::class, 'kontendata'])
        ->whereNumber('konten')
        ->name('konten.data');

    Route::get('/admin/kontendata/{konten}', [KontenController::class, 'kontendata'])
        ->whereNumber('konten');


    // PROMOTOR
    Route::get('/promotor', [PromotorController::class, 'index'])
        ->name('promotor.index');

    // PREVIEW PROMOTOR
    Route::get('/promotor/{promotor}/preview', [
        PromotorController::class,
        'preview'
    ])
        ->whereNumber('promotor')
        ->name('promotor.preview');

    // PROXY FETCH API PROMOTOR
    Route::get('/promotor/fetch-api/{detail}', [
        PromotorController::class,
        'fetchApi'
    ])
        ->whereNumber('detail')
        ->name('promotor.fetch_api');

    // DETAIL PROMOTOR
    Route::get('/promotor/{promotor}', [
        PromotorController::class,
        'show'
    ])
        ->whereNumber('promotor')
        ->name('promotor.show');


    // ADMIN
    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');


    /*
    |--------------------------------------------------------------------------
    | KHUSUS ADMIN SISTEM
    |--------------------------------------------------------------------------
    */

    Route::middleware(AdminOnly::class)->group(function () {

        // PENGELOLAAN PENGGUNA
        Route::resource('pengguna', PenggunaController::class)
            ->except(['index', 'show']);

        // PENGELOLAAN KATEGORI
        Route::resource('kategori', KategoriController::class)
            ->except(['index', 'show']);

        // PENGELOLAAN SUBKATEGORI
        Route::resource('subkategori', SubkategoriController::class)
            ->except(['index', 'show']);

        // PENGELOLAAN KONTEN
        Route::resource('konten', KontenController::class)
            ->except(['index', 'show']);

        // PENGELOLAAN DATA ENDPOINT KONTEN (KONTEN DATA)
        Route::post('/kontendata/{konten}', [KontenController::class, 'storeKontendata'])
            ->whereNumber('konten')
            ->name('kontendata.store');

        Route::put('/kontendata/item/{item}', [KontenController::class, 'updateKontendata'])
            ->whereNumber('item')
            ->name('kontendata.update');

        Route::delete('/kontendata/item/{item}', [KontenController::class, 'destroyKontendata'])
            ->whereNumber('item')
            ->name('kontendata.destroy');

        // PENGELOLAAN PROMOTOR
        Route::resource('promotor', PromotorController::class)
            ->except(['index', 'show']);

        // PENGELOLAAN ADMIN
        Route::resource('admin', AdminController::class)
            ->except(['index', 'show']);

    });


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

});


/*
|--------------------------------------------------------------------------
| DASHBOARD PROMOTOR (WEBPROMOTOR)
|--------------------------------------------------------------------------
*/

Route::get('/promotor/embed/dashboard', [WebpromotorDashboardController::class, 'index'])
    ->name('webpromotor.embed.dashboard');

Route::middleware('auth')
    ->prefix('promotor')
    ->name('webpromotor.')
    ->group(function () {

        Route::get('/dashboard', [WebpromotorDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/barang-jasa', [WebpromotorBarangJasaController::class, 'index'])
            ->name('barang-jasa.index');

        Route::get('/keuangan', [WebpromotorKeuanganController::class, 'index'])
            ->name('keuangan.index');

        Route::get('/statistik', [WebpromotorStatistikController::class, 'index'])
            ->name('statistik.index');

        Route::get('/pengaduan', [WebpromotorPengaduanController::class, 'index'])
            ->name('pengaduan.index');

        Route::get('/perijinan', [WebpromotorPerijinanController::class, 'index'])
            ->name('perijinan.index');

        Route::get('/surat-elektronik', [WebpromotorSuratElektronikController::class, 'index'])
            ->name('surat-elektronik.index');

        Route::get('/jdihn', [WebpromotorJdihnController::class, 'index'])
            ->name('jdihn.index');

        Route::get('/kepegawaian', [WebpromotorKepegawaianController::class, 'index'])
            ->name('kepegawaian.index');

        Route::get('/kependudukan', [WebpromotorKependudukanController::class, 'index'])
            ->name('kependudukan.index');

        Route::get('/ppdb', [WebpromotorPpdbController::class, 'index'])
            ->name('ppdb.index');

        Route::get('/harga-komoditas', [WebpromotorHargaKomoditasController::class, 'index'])
            ->name('harga-komoditas.index');

        Route::get('/realisasi-anggaran', [WebpromotorRealisasiAnggaranController::class, 'index'])
            ->name('realisasi-anggaran.index');
    });


/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::post(
    '/promotor/{promotor}/details', [PromotorDetailController::class, 'store']
)->name('promotor.details.store');

Route::put(
    '/promotor/{promotor}/details/{detail}', [PromotorDetailController::class, 'update']
)->name('promotor.details.update');

Route::delete(
    '/promotor/{promotor}/details/{detail}', [PromotorDetailController::class, 'destroy']
)->name('promotor.details.destroy');