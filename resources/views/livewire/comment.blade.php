<?php

use Livewire\Volt\Component;

/**
 * Livewire Volt Component: Comment System
 * A Single File Component (SFC) handling relationship-agnostic comments.
 */
new class extends Component {
    // The polymorphic parent model (Question or Answer)
    public $commentable = null;

    // Toggles the visibility of the new comment form
    public $showForm = false;

    // Stores the input text for a new comment
    public $body = '';

    // Store action: validates and persists the new comment to the database
    public function store()
    {
        $this->validate([
            'body' => 'required|string|max:1000',
        ]);

        $this->commentable->comments()->create([
            'content' => $this->body,
            'user_id' => auth()->id(),
        ]);

        // Reset component state after saving
        $this->body = '';
        $this->showForm = false;
    }
};
?>

<div>
    {{-- 3️⃣ DISPLAY EXISTING COMMENTS --}}
    {{-- We loop through the 'comments' relationship of whatever model was passed to us. --}}
    <ul class="my-4 space-y-2">
        @foreach ($commentable->comments as $comment)
        <li class="flex items-center gap-2" wire:key="comment-item-{{ $comment->id }}">

            {{-- El cuadro blanco con el contenido a la izquierda --}}
            <div class="flex-1 bg-white/10 p-3 rounded-lg">
                <p class="text-sm text-gray-300">{{ $comment->content }}</p>

                <p class="text-xs text-gray-500 mt-1">
                    {{ $comment->user->name }} | {{ $comment->created_at->diffForHumans() }}
                </p>
            </div>

            {{-- Corazón por fuera a la derecha --}}
            <div class="flex-shrink-0">
                <livewire:heart :heartable="$comment" wire:key="heart-comment-{{ $comment->id }}"/>
            </div>
        </li>
        @endforeach
    </ul>
    @auth

    {{-- 4️⃣ TOGGLE FORM BUTTON --}}
    @if (!$showForm)
    <p class="mt-2">
        <a href="#" wire:click.prevent="$toggle('showForm')" class="text-xs text-blue-400 hover:underline">
            Agregar comentario
        </a>
    </p>
    @else
    {{-- 5️⃣ THE COMMENT FORM --}}
    <div class="mt-2">
        <span class="text-xs text-gray-400">Formulario de comentario:</span>
        <form wire:submit="store" class="mt-1">
            <div class="flex gap-2">
                <input type="text" wire:model="body" class="w-full rounded-md bg-gray-900 border-gray-700 text-white text-xs p-2 focus:ring-gray-800 focus:border-blue-500 outline-none" placeholder="Escribe tu comentario aquí..." required autofocus>
                <button type="button" wire:click="$toggle('showForm')" class="text-xs text-gray-300 hover:underline cursor-pointer">
                    Cancelar
                </button>
                <button type="submit" class="text-xs text-white bg-blue-600 hover:bg-blue-500 rounded-md px-3 py-1 cursor-pointer">
                    Comentar
                </button>
            </div>
            @error('body') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
        </form>
    </div>
    @endif

    @else
    {{-- Si el usuario no está autenticado, mostramos un mensaje --}}
    <p class="mt-2 text-xs text-gray-500">
        <a href="{{ route('login') }}" class="text-blue-400 hover:underline">
            Inicia sesión para agregar un comentario
        </a>
    </p>
    @endauth
</div>
