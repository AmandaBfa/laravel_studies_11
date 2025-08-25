<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>



    <div class="py-10">

        {{-- create post --}}
        {{-- @empty($posts->count())
            <div class="max-w-7xl mx-auto mb-6 px-8 mt-4 text-center mb-5">
                <p class="text-gray-400 mb-5">No posts found</p>
                @can('post.create')
                    <a href="{{ route('post.create') }}"
                        style="background-color: #1D4ED8; color: white; font-weight: bold; padding: 0.5rem 1.5rem; border-radius: 0.375rem; text-decoration: none;">Create
                        Post</a>
                @endcan
            </div>
        @else
            @can('post.create')
                <div class="max-w-7xl mx-auto mb-6 px-8 mt-4">
                    <a href="{{ route('post.create') }}"
                        style="background-color: #1D4ED8; color: white; font-weight: bold; padding: 0.5rem 1.5rem; border-radius: 0.375rem; text-decoration: none;">Create
                        Post</a>
                    {{-- class="bg-blue-700 houver:bg-blue-900 text-white font-bold py-2 px-6 rounded" 
                </div>
            @endcan
        @endempty --}}

        {{-- AS ALTERAÇÕES DE LAYOUT FEITAS PELO CHAT GPT PQ O TAIWILD NÃO ESTA FUNCIONANDO!!!!!!!!!!!!!!! --}}
        @empty($posts->count())
            <div style="max-width: 1120px; margin: 1rem auto 1.5rem auto; padding: 0 2rem; text-align: center;">

                <p style="color: #9CA3AF; margin-bottom: 1.25rem;">No posts found</p>

                @can('post.create')
                    <a href="{{ route('post.create') }}"
                        style="background-color: #1D4ED8; color: white; font-weight: bold; padding: 0.5rem 1.5rem; border-radius: 0.375rem; text-decoration: none;">
                        Create Post
                    </a>
                @endcan
            </div>
        @else
            @can('post.create')
                <div style="max-width: 1120px; margin: 1rem auto 1.5rem auto; padding: 0 2rem;">
                    <a href="{{ route('post.create') }}"
                        style="background-color: #1D4ED8; color: white; font-weight: bold; padding: 0.5rem 1.5rem; border-radius: 0.375rem; text-decoration: none;">
                        Create Post
                    </a>
                </div>
            @endcan
        @endempty



        @foreach ($posts as $post)
            <x-post-component :post="$post" />
        @endforeach

    </div>
</x-app-layout>
