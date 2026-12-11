<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Редагувати новину
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <form action="{{ route('news.update', $news) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Заголовок новини</label>
                        <input type="text" name="title" value="{{ old('title', $news->title) }}" required
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Текст новини</label>
                        <textarea name="content" rows="6" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">{{ old('content', $news->content) }}</textarea>
                        @error('content')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-4">
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Зберегти зміни
                        </button>
                        <a href="{{ route('news.show', $news) }}" class="text-gray-600 hover:underline text-sm">Скасувати</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>