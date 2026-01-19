@if (isset($user))
    <div class="card border border-base-300 shadow-md">
        {{-- ヘッダー：ユーザー名 --}}
        <div class="card-body bg-base-200">
            <h2 class="card-title text-2xl">{{ $user->name }}</h2>

            {{-- フォローボタン（自分以外の場合のみ表示） --}}
            @if (Auth::id() !== $user->id)
                <div class="mt-2">
                    @livewire('follow-button', ['targetUser' => $user], key($user->id))
                </div>
            @endif
        </div>

        {{-- ユーザーのGravatar画像 --}}
        <figure class="bg-base-100">
            <img src="{{ Gravatar::get($user->email, ['size' => 500]) }}"
                 alt="{{ $user->name }}のプロフィール画像"
                 class="w-full object-cover" />
        </figure>

        {{-- フォロー・フォロワー数 --}}
        <div class="card-body text-sm text-gray-600 border-t border-base-300">
            <div class="flex justify-around">
                <a href="{{ route('users.followings', $user->id) }}" class="hover:underline">
                    フォロー中：{{ $user->followings()->count() }}
                </a>
                <a href="{{ route('users.followers', $user->id) }}" class="hover:underline">
                    フォロワー：{{ $user->followers()->count() }}
                </a>
            </div>
        </div>
    </div>
@endif

