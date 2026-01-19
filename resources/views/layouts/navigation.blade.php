@auth
    <li>
        <a href="{{ route('users.favorites', Auth::id()) }}" class="text-sm text-gray-700 hover:underline">
            お気に入り一覧
        </a>
    </li>
@endauth
