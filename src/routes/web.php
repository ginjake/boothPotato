<?php
use App\Http\Controllers\TwitterLoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GiftController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware('throttle:15,1')->get('/login/twitter', [TwitterLoginController::class, 'redirectToProvider'])->name('twitter.login');
Route::middleware('throttle:15,1')->get('/login/twitter/callback', [TwitterLoginController::class, 'handleProviderCallback']);

Route::controller(GiftController::class)->prefix('gift')->group(function () {
    Route::get('create', 'create')->name('gift.create');
    Route::post('store', 'store')->middleware('throttle:30,1')->name('gift.store');
    Route::get('edit/{gift}', 'edit')->name('gift.edit');
    Route::post('update/{gift}', 'update')->name('gift.update');
    Route::delete('destroy/{gift}', 'destroy')->name('gift.destroy');
});

Route::get('/', [LoginController::class, 'showLoginForm']);
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');
Route::middleware('throttle:60,1')->get('/home', [HomeController::class, 'index'])->name('home');
