@if (isset($microposts) && $microposts->count())
    <ul class="list-none space-y-4 mt-4">
        @foreach ($microposts as $micropost)
            <li class="flex items-start gap-x-3">
                {{-- Gravatarアイコン --}}
                <div class="avatar">
                    <div class="w-12 rounded">
                        <img src="{{ Gravatar::get($micropost->user->email) }}" alt="{{ $micropost->user->name }}のアイコン" />
                    </div>
                </div>

                {{-- 投稿内容 --}}
                <div class="flex-1">
                    <div class="text-sm text-gray-600">
                        <a href="{{ route('users.show', $micropost->user->id) }}" class="font-semibold text-blue-600 hover:underline">
                            {{ $micropost->user->name }}
                        </a>
                        <span class="text-gray-400">さん・{{ $micropost->created_at->format('Y/m/d H:i') }}</span>
                    </div>

                    <p class="mt-1 text-gray-800 whitespace-pre-line">
                        {{ $micropost->content }}
                    </p>

                    <div class="mt-2 flex items-center gap-x-3">
                        {{-- 投稿削除ボタン（投稿者本人のみ） --}}
                        @if (Auth::id() === $micropost->user_id)
                            <form method="POST" action="{{ route('microposts.destroy', $micropost->id) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="btn btn-error btn-sm normal-case"
                                    onclick="return confirm('投稿（ID: {{ $micropost->id }}）を削除しますか？')">
                                    削除
                                </button>
                            </form>
                        @endif

                        {{-- お気に入り追加／解除ボタン --}}
                        @auth
                            @if (Auth::user()->is_favoriting($micropost))
                                <form method="POST" action="{{ route('favorites.destroy', $micropost->id) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline btn-sm text-yellow-500 border-yellow-400 hover:bg-yellow-100">
                                        ★ お気に入り解除
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('favorites.store', $micropost->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-outline btn-sm text-gray-500 border-gray-300 hover:bg-gray-100">
                                        ☆ お気に入り追加
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </li>
        @endforeach
    </ul>

    {{-- ページネーション --}}
    <div class="mt-6">
        {{ $microposts->links() }}
    </div>
@else
    <p class="text-gray-500 mt-4">投稿はまだありません。</p>
@endif

