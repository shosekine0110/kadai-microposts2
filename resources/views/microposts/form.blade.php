@if (Auth::check())
    <form action="{{ route('microposts.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <textarea name="content" rows="3" class="w-full border rounded p-3" placeholder="いまどうしてる？">{{ old('content') }}</textarea>
            @error('content')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                投稿する
            </button>
        </div>
    </form>
@endif
