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
    <ul class="my-4 space-y-3">
        @foreach ($commentable->comments as $comment)
        <li class="flex items-start gap-3 group" wire:key="comment-item-{{ $comment->id }}">

            {{-- El cuadro blanco con el contenido a la izquierda --}}
            <div class="flex-1 bg-neutral-950/40 border border-neutral-800/60 p-3.5 rounded-xl hover:border-neutral-700/50 transition-colors shadow-sm">
                <p class="text-[13px] text-neutral-300 leading-relaxed">{{ $comment->content }}</p>

                <div class="flex items-center gap-2 mt-2 pt-2 border-t border-neutral-800/40">
                    <span class="w-4 h-4 rounded-full bg-neutral-800 flex items-center justify-center text-[10px] text-neutral-400 font-bold">
                        {{ substr($comment->user->name, 0, 1) }}
                    </span>
                    <span class="text-xs font-medium text-neutral-400">{{ $comment->user->name }}</span>
                    <span class="text-neutral-600 text-[10px]">&bull;</span>
                    <span class="text-[11px] text-neutral-500">{{ $comment->created_at->diffForHumans() }}</span>
                </div>
            </div>

            {{-- Corazón por fuera a la derecha --}}
            <div class="flex-shrink-0 pt-2 opacity-60 group-hover:opacity-100 transition-opacity">
                <livewire:heart :heartable="$comment" wire:key="heart-comment-{{ $comment->id }}"/>
            </div>
        </li>
        @endforeach
    </ul>
    @auth

    {{-- 4️⃣ TOGGLE FORM BUTTON --}}
    @if (!$showForm)
    <div class="mt-4 pt-2">
        <button wire:click.prevent="$toggle('showForm')" class="inline-flex items-center gap-1.5 text-xs font-medium text-indigo-400 hover:text-indigo-300 transition-colors">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
            Agregar un comentario
        </button>
    </div>
    @else
    {{-- 5️⃣ THE COMMENT FORM --}}
    <div class="mt-4 bg-neutral-900/50 p-4 rounded-xl border border-neutral-800/80 shadow-inner">
        <form wire:submit="store">
            <div class="relative">
                <textarea wire:model="body" rows="2" class="w-full rounded-lg bg-neutral-950/80 border border-neutral-700/60 text-neutral-200 text-sm p-3 pb-12 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all placeholder-neutral-600 resize-y" placeholder="Escribe tu comentario aquí..." required autofocus></textarea>
                
                <div class="absolute bottom-2 right-2 flex items-center gap-2">
                    <button type="button" wire:click="$toggle('showForm')" class="px-3 py-1.5 text-xs font-medium text-neutral-400 hover:text-neutral-200 transition-colors cursor-pointer rounded-md hover:bg-neutral-800/50">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-1.5 text-xs font-semibold text-white bg-indigo-600 hover:bg-indigo-500 rounded-md shadow-md shadow-indigo-500/20 transition-all transform hover:-translate-y-0.5 cursor-pointer">
                        Comentar
                    </button>
                </div>
            </div>
            @error('body') <div class="mt-2 text-red-400 text-xs flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>{{ $message }}</div> @enderror
        </form>
    </div>
    @endif

    @else
    {{-- Si el usuario no está autenticado, mostramos un mensaje --}}
    <div class="mt-4 p-3 bg-neutral-900/30 rounded-lg border border-neutral-800/40 border-dashed text-center">
        <p class="text-xs text-neutral-500">
            <a href="{{ route('login') }}" class="font-medium text-indigo-400 hover:text-indigo-300 transition-colors">
                Inicia sesión
            </a>
            para participar en los comentarios
        </p>
    </div>
    @endauth
</div>
