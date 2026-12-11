<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <a href="{{ route('news.index') }}" class="text-sm text-indigo-600 hover:underline">← Назад до новин</a>
            @if(auth()->id() === $news->user_id)
                <div class="flex gap-3">
                    <a href="{{ route('news.edit', $news) }}" class="px-3 py-1 bg-yellow-500 text-white rounded text-sm">Редагувати</a>
                    <form action="{{ route('news.destroy', $news) }}" method="POST" onsubmit="return confirm('Видалити цю новину?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-sm">Видалити</button>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <article class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">{{ $news->title }}</h1>
                <p class="text-sm text-gray-500 mt-1">
                    Автор: <strong>{{ $news->user->name }}</strong> · {{ $news->created_at->format('d.m.Y H:i') }}
                </p>
                <div class="mt-4 text-gray-800 whitespace-pre-line leading-relaxed">
                    {{ $news->content }}
                </div>
            </article>

            <!-- Секція коментарів -->
            <section class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">Коментарі ({{ $news->comments->count() }})</h3>

                @auth
                    <form action="{{ route('comments.store', $news) }}" method="POST" class="space-y-3">
                        @csrf
                        <textarea name="body" rows="3" placeholder="Напишіть ваш коментар..." required
                                  class="w-full rounded-md border-gray-300 shadow-sm">{{ old('body') }}</textarea>
                        @error('body')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                            Надіслати коментар
                        </button>
                    </form>
                @else
                    <p class="text-sm text-gray-600">
                        Щоб залишити коментар, будь ласка, <a href="{{ route('login') }}" class="text-indigo-600 underline">увійдіть</a> або <a href="{{ route('register') }}" class="text-indigo-600 underline">зареєструйтеся</a>.
                    </p>
                @endauth

                <div class="divide-y divide-gray-200 pt-2">
                    @forelse($news->comments as $comment)
                        <div class="py-3 flex justify-between items-start">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $comment->user->name }}
                                    <span class="text-xs font-normal text-gray-400 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                                </p>
                                <p class="text-gray-700 mt-1">{{ $comment->body }}</p>
                            </div>

                            @if(auth()->id() === $comment->user_id)
                                <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-600 hover:underline">Видалити</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-500 py-2">Коментарів ще немає.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
</x-app-layout>