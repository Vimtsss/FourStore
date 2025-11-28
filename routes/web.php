<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    HomeController, AuthController, GameController, CartController, TransaksiController, PaymentController
};
use App\Http\Controllers\Admin\{
    DashboardController, GameController as AdminGameController, TransaksiController as AdminTransaksiController, PaymentController as AdminPaymentController
};

/* Public */
Route::get('/', [HomeController::class,'index'])->name('home');

/* Auth */
Route::get('/login',[AuthController::class,'login'])->name('login');
Route::post('/login',[AuthController::class,'loginPost'])->name('login.post');
Route::get('/register',[AuthController::class,'register'])->name('register');
Route::post('/register',[AuthController::class,'registerPost'])->name('register.post');
Route::post('/logout',[AuthController::class,'logout'])->name('logout');

/* Game (user) */
Route::get('/games',[GameController::class,'index'])->name('games.index');
Route::get('/games/{id}',[GameController::class,'show'])->name('games.show');

/* Cart & Checkout (auth) */
Route::middleware('auth')->group(function() {
    Route::get('/cart',[CartController::class,'index'])->name('cart.index');
    Route::get('/cart/add/{id}',[CartController::class,'add'])->name('cart.add');
    Route::get('/cart/remove/{id}',[CartController::class,'remove'])->name('cart.remove');
    Route::get('/checkout',[CartController::class,'checkout'])->name('cart.checkout');
    Route::post('/checkout/process',[CartController::class,'processCheckout'])->name('cart.process');

    Route::get('/my-transactions',[TransaksiController::class,'index'])->name('transaksi.index');
    Route::get('/my-transactions/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
    // Top up saldo (customer)
    Route::get('/topup', [PaymentController::class, 'show'])->name('topup');
});

/* Admin routes */
/* Admin routes */
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Games resource
    Route::resource('games', AdminGameController::class);
    
    // Transaksi resource (akan generate admin.transaksis.index, admin.transaksis.show, dll)
    Route::resource('transaksis', AdminTransaksiController::class)->only(['index']);
    
    // Custom route untuk update status
    Route::post('/transaksis/{id}/update-status', [AdminTransaksiController::class, 'updateStatus'])
        ->name('transaksis.updateStatus');

    // Admin top-up user
    Route::post('/users/topup', [DashboardController::class, 'topUpUser'])->name('users.topup');

    // Admin manage payment info (Whatsapp link & QRIS)
    Route::get('/payment', [AdminPaymentController::class, 'edit'])->name('payment.edit');
    Route::post('/payment', [AdminPaymentController::class, 'update'])->name('payment.update');
});