<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\UserFollowController;
use App\Http\Controllers\MicropostsController;
use App\Http\Controllers\FavoriteController; // ← お気に入り機能のコントローラ

// トップページ
Route::get('/', [MicropostsController::class, 'index'])->name('home');

// ダッシュボード（ログイン後のリダイレクト先）
Route::get('/dashboard', [MicropostsController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// 認証が必要なルートグループ
Route::middleware(['auth'])->group(function () {
    // フォロー機能のルーティング
    Route::prefix('users/{id}')->group(function () {
        Route::post('follow', [UserFollowController::class, 'store'])->name('user.follow');
        Route::delete('unfollow', [UserFollowController::class, 'destroy'])->name('user.unfollow');
        Route::get('followings', [UsersController::class, 'followings'])->name('users.followings');
        Route::get('followers', [UsersController::class, 'followers'])->name('users.followers');
        Route::get('favorites', [UsersController::class, 'favorites'])->name('users.favorites'); // ← お気に入り一覧ページ
    });

    // ユーザー一覧・詳細ページ
    Route::resource('users', UsersController::class)->only(['index', 'show']);

    // Micropostの投稿・削除
    Route::resource('microposts', MicropostsController::class)->only(['store', 'destroy']);

    // お気に入り機能のルーティング（Micropost単位で追加・解除）
    Route::post('/microposts/{id}/favorite', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/microposts/{id}/unfavorite', [FavoriteController::class, 'destroy'])->name('favorites.destroy');

    // 設定ページ（Volt使用時）
    // Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    // Volt::route('settings/password', 'settings.password')->name('settings.password');
    // Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    // 設定ページのリダイレクト
    Route::redirect('settings', 'settings/profile');
});

// 認証関連ルート
require __DIR__.'/auth.php';
