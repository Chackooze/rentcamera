<?php
use App\Http\Controllers\{AdminController, CartController, OrderController, ProfileController, RentalController};
use App\Http\Middleware\AdminOnly;
use App\Models\Equipment;
use Illuminate\Foundation\Http\Middleware\{ValidateCsrfToken, VerifyCsrfToken};
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome', [
    'cats' => Equipment::selectRaw('category, count(*) as n, sum(stock) as units')->groupBy('category')->get()->keyBy('category'),
]));

Route::get('/media/equipment/{file}', function (string $file) {
    $p = 'equipment/' . basename($file);
    abort_unless(Storage::disk('public')->exists($p), 404);
    return response()->file(Storage::disk('public')->path($p), ['Cache-Control' => 'public, max-age=86400']);
})->where('file', '[A-Za-z0-9._-]+')->name('media');

Route::post('/doku/notification', [OrderController::class, 'dokuNotify'])
    ->withoutMiddleware([ValidateCsrfToken::class, VerifyCsrfToken::class])->name('doku.notify');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [RentalController::class, 'dashboard'])->name('dashboard');
    Route::get('/catalog', [RentalController::class, 'catalog'])->name('catalog');
    Route::get('/equipment/{equipment}/calendar', [RentalController::class, 'calendar'])->name('calendar');

    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/dates', [CartController::class, 'dates'])->name('cart.dates');
    Route::patch('/cart/{equipment}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{equipment}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/status', [OrderController::class, 'status'])->name('orders.status');
    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    Route::post('/orders/{order}/pickup', [OrderController::class, 'pickup'])->name('orders.pickup');
    Route::post('/orders/{order}/return', [OrderController::class, 'giveBack'])->name('orders.return');
    Route::get('/orders/{order}/photo/{type}', [OrderController::class, 'photo'])->whereIn('type', ['pickup', 'return'])->name('orders.photo');

    Route::prefix('admin')->name('admin.')->middleware(AdminOnly::class)->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::resource('equipment', AdminController::class)->except(['index', 'show']);
        Route::post('midtrans-check', [AdminController::class, 'midtransCheck'])->name('midtrans');
        Route::patch('orders/{order}', [AdminController::class, 'status'])->name('orders.status');
    });
});

// Profil hanya butuh login (boleh memperbaiki email sebelum terverifikasi)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
});

require __DIR__ . '/auth.php';
