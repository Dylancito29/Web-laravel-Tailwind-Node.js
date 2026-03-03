<x-forum.layouts.app>
<div class="my-8">

        {{-- Loop through the paginated collection of questions --}}
        @foreach ($questions as $question)

        <div class="mb-4">
            <h2 class="text-2xl font-bold">
                {{-- Link to individual question detail page --}}
                <a href="{{ route('questions.show', $question) }}" class="hover:underline">
                    {{ $question->title }}
                </a>
            </h2>

            {{-- Metadata display (Eager loaded relationships) --}}
            <div class="flex gap-2">
                <p class="text-xs text-gray-500">
                    <span class="font-semibold"> {{ $question->user->name }} </span> |
                    {{ $question->category->name }} |
                    {{ $question->created_at->diffForHumans() }}
                </p>
            </div>
        </div>

        @endforeach

        {{-- Renders Tailwind-styled pagination links automatically --}}
        {{ $questions->links() }}
    </div>
</x-forum.layouts.app>
