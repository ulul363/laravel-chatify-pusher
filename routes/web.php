<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Chatify\Http\Controllers\MessagesController;
use App\Events\MyEvent;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/test-pusher', function () {
    event(new MyEvent('Hello world dari Laravel!'));
    return 'Event sudah dikirim!';
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/chatify', [MessagesController::class, 'index'])->name('chatify');

});

require __DIR__ . '/auth.php';
