<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <title>Microposts</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- ViteでビルドしたCSSとJS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800 min-h-screen">

    {{-- ナビゲーションバー --}}
    @include('commons.navbar')

    <div class="container mx-auto px-4 py-6">
        {{-- フラッシュメッセージやエラー --}}
        @include('commons.error_messages')

        {{-- 各ページの中身 --}}
        @yield('content')
    </div>

</body>
</html>

