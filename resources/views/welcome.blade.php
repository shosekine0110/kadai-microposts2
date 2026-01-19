@extends('layouts.app')

@section('content')
    @auth
        <div class="sm:grid sm:grid-cols-3 sm:gap-10">
            {{-- サイドバー：ユーザー情報 --}}
            <aside class="mt-4">
                @include('users.card')
            </aside>

            {{-- メイン：投稿フォームと投稿一覧 --}}
            <div class="sm:col-span-2 space-y-6 mt-4">
                {{-- 投稿フォーム --}}
                @include('microposts.form')

                {{-- 投稿一覧 --}}
                @include('microposts.microposts')
            </div>
        </div>
    @else
        {{-- 未ログイン時のウェルカム表示 --}}
        <div class="prose hero bg-base-200 mx-auto max-w-full rounded">
            <div class="hero-content text-center my-10">
                <div class="max-w-md mb-10">
                    <h2>Welcome to the Microposts</h2>
                    <p>ログインして、みんなの投稿を見たり、自分の投稿をシェアしよう！</p>
                    <a class="btn btn-neutral btn-lg mt-4" href="{{ route('register') }}">Sign up now!</a>
                </div>
            </div>
        </div>
    @endauth
@endsection
