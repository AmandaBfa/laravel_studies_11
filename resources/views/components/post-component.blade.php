<div class="mt-3">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        {{-- <div class="bg-white dark:bg-gray-700 overflow-hidden shadow-sm sm:rounded-lg"> --}}
        <div
            class="{{ Auth::user()->id === $post->user_id ? 'bg-blue-100' : 'bg-white' }} dark:bg-gray-700 overflow-hidden shadow-sm sm:rounded-lg">
            {{-- <div class="{{ Auth::user()->id === $post->user_id ? 'bg-blue-100' : 'bg-white' }} bg-white dark:bg-gray-700 overflow-hidden shadow-sm sm:rounded-lg"> --}}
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

                <div class="mt-3 ps-5 text-end">
                    {{-- post delete --}}
                    @can('post.delete', $post)
                        <form action="{{ route('post.delete', $post->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="py-2 px-6 rounded"
                                style="background-color: #f87171; color: #fff; font-weight: bold; padding: 0.5rem 1.5rem; border-radius: 0.375rem; text-decoration: none;"
                                onmouseover="this.style.backgroundColor='#dc2626';"
                                onmouseout="this.style.backgroundColor='#f87171';">
                                Delete
                            </button>
                        </form>
                    @endcan
                </div>

            </div>
        </div>
    </div>
</div>
