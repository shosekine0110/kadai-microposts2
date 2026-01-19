@extends('layouts.app')

@section('content')
    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <h2 class="text-xl font-semibold leading-tight text-gray-800 mb-4">
                {{ $user->name }}さんのお気に入り投稿
            </h2>

            {{-- 投稿一覧を表示する共通パーシャルを読み込む --}}
            @include('microposts.microposts', ['microposts' => $microposts])
        </div>
    </div>
@endsection

