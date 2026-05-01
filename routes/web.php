<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [CategoryController::class, 'dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::post('/profile/photo/update', [UserController::class, 'updateProfilePhoto'])->name('profile.photo.update');

/////////////////////////////////// routes/web.php

Route::get('/payment', [CategoryController::class, 'payment'])->name('payment');
Route::view('/vue', 'vue')->name('vue.page');



////////////////////////////////////////////////////////////////////////

Route::post('/add-to-cart', function (Request $request) {
    $cartItems = session()->get('cart', []);
    $cartItems[] = [
        'item_id' => $request->item_id,
        'image' => $request->image
    ];
    session()->put('cart', $cartItems);
    return response()->json(['success' => true]);
});



Route::post('/order', [OrderController::class, 'store'])->name('order.store');



require __DIR__ . '/auth.php';
