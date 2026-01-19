<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Micropost;

class MicropostsController extends Controller
{
    public function index()
    {
        $data = [];

        if (Auth::check()) {
            /** @var \App\Models\User $user */
            $user = Auth::user();

            $microposts = $user->feedMicroposts()
                ->with('user')
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            $data = [
                'user' => $user,
                'microposts' => $microposts,
            ];
        }

        return view('welcome', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required|max:255',
        ]);

        $request->user()->microposts()->create([
            'content' => $request->content,
        ]);

        return back()->with('success', '投稿しました！');
    }

    public function destroy(string $id)
    {
        $micropost = Micropost::findOrFail($id);

        if (Auth::id() === $micropost->user_id) {
            $micropost->delete();
            return back()->with('success', '投稿を削除しました');
        }

        return back()->with('error', '削除できませんでした');
    }
}
