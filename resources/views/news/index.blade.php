<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Стрічка новин
            </h2>
            @auth
                <a href="{{ route('news.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-medium hover:bg-indigo-700">
                    + Додати новину
                </a>
            @else
                <div class="space-x-2">
                    <a href="{{ route('login') }}" class="text-sm text-indigo-600 underline">Увійти</a>
                    <a href="{{ route('register') }}" class="text-sm text-gray-600 underline">Реєстрація</a>
                </div>
            @endauth
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-green-100 border border-green-400 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($newsList->count() > 0)
                @foreach($newsList as $item)
                    <article class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                        <div class="flex justify-between items-start">
                            <h3 class="text-xl font-bold text-gray-900">
                                <a href="{{ route('news.show', $item) }}" class="hover:text-indigo-600">
                                    {{ $item->title }}
                                </a>
                            </h3>
                            <span class="text-xs text-gray-500">{{ $item->created_at->format('d.m.Y H:i') }}</span>
                        </div>

                        <p class="text-sm text-gray-500 mt-1">
                            Автор: <strong>{{ $item->user->name }}</strong> · Коментарів: {{ $item->comments_count }}
                        </p>

                        <p class="mt-3 text-gray-700">
                            {{ \Illuminate\Support\Str::limit($item->content, 200) }}
                        </p>

                        <div class="mt-4">
                            <a href="{{ route('news.show', $item) }}" class="text-indigo-600 hover:underline text-sm font-medium">
                                Читати повністю та коментувати →
                            </a>
                        </div>
                    </article>
                @endforeach
            @else
                <div class="bg-white p-6 rounded-lg shadow-sm text-center text-gray-500">
                    Новин поки немає. Будьте першим, хто додасть новину!
                </div>
            @endif

            <div>
                {{ $newsList->links() }}
            </div>
        </div>
    </div>
</x-app-layout>