<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Micropost;

class FavoriteController extends Controller
{
    /**
     * 投稿をお気に入り登録する
     */
    public function store($id)
    {
        $micropost = Micropost::findOrFail($id);
        Auth::user()->favorite($micropost->id);

        return back()->with('success', 'お気に入りに追加しました！');
    }

    /**
     * 投稿のお気に入りを解除する
     */
    public function destroy($id)
    {
        $micropost = Micropost::findOrFail($id);
        Auth::user()->unfavorite($micropost->id);

        return back()->with('success', 'お気に入りを解除しました');
    }
}
