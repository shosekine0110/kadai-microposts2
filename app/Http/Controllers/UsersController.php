<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index()
    {
        // ユーザー一覧をidの降順で取得
        $users = User::orderBy('id', 'desc')->paginate(10);

        return view('users.index', [
            'users' => $users
        ]);
    }

    public function show($id)
    {
        // idの値でユーザーを検索して取得
        $user = User::findOrFail($id);

        // 関係するモデルの件数とお気に入り数をロード
        $user->loadRelationshipCounts();
        $user->loadCount('favorites');

        // ユーザーの投稿一覧を作成日時の降順で取得
        $microposts = $user->microposts()->orderBy('created_at', 'desc')->paginate(10);

        return view('users.show', [
            'user' => $user,
            'microposts' => $microposts
        ]);
    }

    public function favorites($id)
    {
        // idの値でユーザーを検索して取得
        $user = User::findOrFail($id);

        // 関係するモデルの件数とお気に入り数をロード
        $user->loadRelationshipCounts();
        $user->loadCount('favorites');

        // お気に入りした投稿を取得（投稿主の情報も一緒に）
        $favorites = $user->favorites()->with('user')->orderByDesc('created_at')->paginate(10);

        return view('users.favorites', [
            'user' => $user,
            'microposts' => $favorites,
        ]);
    }

    public function followings($id)
    {
        // idの値でユーザーを検索して取得
        $user = User::findOrFail($id);

        // 関係するモデルの件数をロード
        $user->loadRelationshipCounts();

        // フォロー中ユーザー一覧を取得
        $followings = $user->followings()->paginate(10);

        return view('users.followings', [
            'user' => $user,
            'users' => $followings,
        ]);
    }

    public function followers($id)
    {
        // idの値でユーザーを検索して取得
        $user = User::findOrFail($id);

        // 関係するモデルの件数をロード
        $user->loadRelationshipCounts();

        // フォロワー一覧を取得
        $followers = $user->followers()->paginate(10);

        return view('users.followers', [
            'user' => $user,
            'users' => $followers,
        ]);
    }
}

