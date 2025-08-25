<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leadin-tight">
            NEW POST
        </h2>
    </x-slot>

    {{-- <div class="max-w-7xl mx-auto mb-6 mt-5 bg-white rounded-sm shadow-s p-10">
        <form action="{{ route('post.store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="title" class="block text-sm font-mediun text-gray-700 dark:text-gray-200">Title</label>
                <input type="text" name="title" id="title"
                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300">
                @error('title')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="content" class="block text-sm font-mediun text-gray-700 dark:text-gray-200">Content of the
                    post</label>
                <textarea name="content" id="content" rows="5"
                    class="mt-1 focus:ring-blue-500 focus:border-blue-500 block w-full shadow-sm sm:text-sm border-gray-300"></textarea>
                @error('content')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3 flex justify-between">
                <a href="{{ route('dashboard') }}"
                    class="bg-blue-700 hover:bg-blue-900 text-white font-bold py-2 px-6 rounded">Cancel</a>
                <button type="submit"
                    class="bg-blue-700 houver:bg-blue-900 text-white font-bold py-2 px-6 rounded">Create Post</button>
            </div>
        </form>
    </div> --}}

    {{-- AS ALTERAÇÕES DE LAYOUT FEITAS PELO CHAT GPT PQ O TAIWILD NÃO ESTA FUNCIONANDO!!!!!!!!!!!!!!! obs.: o original esta em cima, no comentario --}}
    <div
        style="max-width: 1120px; margin: 2rem auto 1.5rem auto; background-color: white; border-radius: 0.25rem; box-shadow: 0 1px 2px rgba(0,0,0,0.1); padding: 2.5rem;">
        <form action="{{ route('post.store') }}" method="post">
            @csrf

            <!-- Title -->
            <div style="margin-bottom: 1rem;">
                <label for="title" style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151;">
                    Title
                </label>
                <input type="text" name="title" id="title"
                    style="margin-top: 0.25rem; display: block; width: 100%; font-size: 0.875rem; border: 1px solid #D1D5DB; border-radius: 0.25rem; padding: 0.5rem; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                @error('title')
                    <div style="color: #EF4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Content -->
            <div style="margin-bottom: 1rem;">
                <label for="content" style="display: block; font-size: 0.875rem; font-weight: 500; color: #374151;">
                    Content of the post
                </label>
                <textarea name="content" id="content" rows="5"
                    style="margin-top: 0.25rem; display: block; width: 100%; font-size: 0.875rem; border: 1px solid #D1D5DB; border-radius: 0.25rem; padding: 0.5rem; box-shadow: 0 1px 2px rgba(0,0,0,0.05);"></textarea>
                @error('content')
                    <div style="color: #EF4444; font-size: 0.875rem; margin-top: 0.25rem;">{{ $message }}</div>
                @enderror
            </div>

            <!-- Buttons -->
            <div style="margin-bottom: 1rem; display: flex; justify-content: space-between;">
                <a href="{{ route('dashboard') }}"
                    style="background-color: #1D4ED8; color: white; font-weight: bold; padding: 0.5rem 1.5rem; border-radius: 0.375rem; text-decoration: none;"
                    onmouseover="this.style.backgroundColor='#1E3A8A';"
                    onmouseout="this.style.backgroundColor='#1D4ED8';">
                    Cancel
                </a>
                <button type="submit"
                    style="background-color: #1D4ED8; color: white; font-weight: bold; padding: 0.5rem 1.5rem; border-radius: 0.375rem; border: none; cursor: pointer;"
                    onmouseover="this.style.backgroundColor='#1E3A8A';"
                    onmouseout="this.style.backgroundColor='#1D4ED8';">
                    Create Post
                </button>
            </div>
        </form>
    </div>


</x-app-layout>
