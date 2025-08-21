<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        {{-- <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div> --}}

        @foreach ($posts as $post)
            <div class="mt-3">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div class="bg-white dark:bg-gray-700 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">

                            <div class="flex justify-between">
                                <div>
                                    <span class="text-gray-500 me-3">Author:</span>
                                    <span class="text-blue-600" style="color:blue">{{ $post->user->name }}</span>
                                </div>
                                <div>
                                    <span class="text-gray-500 me-3">Create at:</span>
                                    <span>{{ $post->created_at }}</span>
                                </div>
                            </div>

                            <div class="mt-3 ps-5">
                                <h1 class="text-xl font-bold">{{ $post->title }}</h1>
                                <p class="mt-3">{{ $post->content }}</p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</x-app-layout>
