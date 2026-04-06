<?php

use App\Livewire\Actions\Logout;
use App\Livewire\Admin\AdminCategory;
use App\Livewire\Admin\AdminDashboard;
use App\Livewire\Admin\AdminProduct;
use App\Livewire\Admin\Datapemesanan;
use App\Livewire\User\Cart;
use App\Livewire\User\Dashboard as UserDashboard;
use App\Livewire\User\Order as UserOrder;
use App\Livewire\User\Profile as UserProfile;
use App\Livewire\User\ProductList;
use App\Livewire\Admin\User as AdminUser;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('user.dashboard');
    }
    return redirect()->route('login');
});



Route::get('profile', UserProfile::class)
    ->middleware(['auth'])
    ->name('profile');

Route::post('logout', function (Logout $logout) {
    $logout();

    return redirect('/');
})->middleware('auth')->name('logout');

Route::get('user/dashboard', UserDashboard::class)
    ->middleware(['auth'])
    ->name('user.dashboard');

Route::get('user/cart', Cart::class)
    ->middleware(['auth'])
    ->name('user.cart');

Route::get('user/order', UserOrder::class)
    ->middleware(['auth'])
    ->name('user.order');

Route::get('user/produk', ProductList::class)
    ->middleware(['auth'])
    ->name('user.produk');


Route::middleware(['auth','admin'])->group(function () {
    // Admin routes
    Route::get('admin/dashboard', AdminDashboard::class)
        ->name('admin.dashboard');
        
    Route::get('admin/kategori', AdminCategory::class)
        ->name('admin.kategori');

    Route::get('admin/produk', AdminProduct::class)
        ->name('admin.produk');
    
    Route::get('admin/datapemesanan', Datapemesanan::class)
        ->name('admin.datapemesanan');  

    Route::get('admin/user', AdminUser::class)
        ->name('admin.user');
});

require __DIR__.'/auth.php';
