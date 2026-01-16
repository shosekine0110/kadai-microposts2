<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\UsersController; // 追記
use App\Http\Controllers\MicropostsController; // ← これが必要！


Route::get('/', [MicropostsController::class, 'index'])->name('home');

Route::get('/dashboard', [MicropostsController::class, 'index'])->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
     // 追記ここから
    Route::prefix('users/{id}')->group(function () {
        Route::post('follow', [UserFollowController::class, 'store'])->name('user.follow');
        Route::delete('unfollow', [UserFollowController::class, 'destroy'])->name('user.unfollow');
        Route::get('followings', [UsersController::class, 'followings'])->name('users.followings');
        Route::get('followers', [UsersController::class, 'followers'])->name('users.followers');
    });
    // 追記ここまで
    Route::redirect('settings', 'settings/profile');
    Route::resource('users', UsersController::class, ['only' => ['index', 'show']]);

    // ★ Microposts のルートを追加（store と destroy だけでOK）
    Route::resource('microposts', MicropostsController::class, [
        'only' => ['store', 'destroy']
    ]);


    //Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    //Volt::route('settings/password', 'settings.password')->name('settings.password');
    //Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';