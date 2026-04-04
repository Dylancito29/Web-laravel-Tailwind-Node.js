{{--
    🎨 BLADE VIEW: The Artist (show.blade.php)
    This file's job is to paint data for the user.
    It receives the data (in this case, $question) from the Controller.

    KEY CONCEPT: "Security"
    {{ $variable }} automatically escapes dangerous characters (like <script> tags).
    It's your built-in shield against XSS attacks.
--}}

{{-- 🏗️ LAYOUT: We wrap everything ins ide our main app layout component --}}
<x-forum.layouts.app>
    <div class="max-w-5xl mx-auto pb-10">
        {{-- TARJETA PRINCIPAL DE LA PREGUNTA --}}
        <div class="bg-neutral-900/60 backdrop-blur-md rounded-2xl shadow-xl shadow-black/20 border border-neutral-800/80 p-6 md:p-8 mt-8 mb-10 transition-all hover:shadow-indigo-500/5 duration-300">
            <div class="flex items-start gap-4 md:gap-6 w-full">

                {{-- Corazón/Voto alineado en la columna izquierda --}}
                <div class="pt-1 flex-shrink-0 flex flex-col items-center justify-start h-full">
                    <livewire:heart :heartable="$question"/>
                </div>

                <div class="w-full flex-grow">
                    {{-- 📌 TITULO Y METADATOS --}}
                    <div class="flex flex-col gap-2">
                        <div class="flex items-center gap-3 w-full flex-wrap">
                            <span class="px-3 py-1 bg-indigo-500/10 text-indigo-400 text-xs font-bold rounded-full border border-indigo-500/20 uppercase tracking-widest shadow-sm">
                                {{ $question->category->name }}
                            </span>
                            <p class="text-xs text-neutral-400 font-medium flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $question->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <h2 class="text-2xl md:text-4xl font-extrabold text-neutral-50 leading-tight mb-1 text-balance">
                            {{ $question->title }}
                        </h2>

                        <div class="flex items-center justify-between border-b border-neutral-800/60 pb-6 mb-6">
                            <div class="flex items-center gap-3 mt-2">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-600 to-purple-600 flex items-center justify-center text-white font-bold text-xs shadow-md">
                                    {{ substr($question->user->name, 0, 1) }}
                                </div>
                                <div class="flex flex-col">
                                    <span class="text-sm font-semibold text-neutral-300">{{ $question->user->name }}</span>
                                    <span class="text-[10px] text-neutral-500">Autor de la pregunta</span>
                                </div>
                            </div>

                            @auth
                            <div class="flex items-center gap-2">
                                @can('update',$question)
                                <a href="{{ route('questions.edit', $question) }}" class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-neutral-300 hover:text-indigo-400 bg-neutral-800/50 hover:bg-indigo-500/10 rounded-lg transition-colors border border-transparent hover:border-indigo-500/20">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    Editar
                                </a>
                                @endcan

                                @can('delete',$question)
                                <form action="{{ route('questions.destroy', $question) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar esta pregunta permanentemente?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="flex items-center gap-1.5 rounded-lg bg-red-500/10 hover:bg-red-500/20 px-3 py-1.5 text-xs font-semibold text-red-400 hover:text-red-300 border border-transparent hover:border-red-500/30 transition-colors cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        Eliminar
                                    </button>
                                </form>
                                @endcan
                            </div>
                            @endauth
                        </div>
                    </div>

                    {{-- 📝 DESCRIPCIÓN --}}
                    <div class="prose prose-invert max-w-none text-neutral-300 leading-relaxed text-[15px] sm:text-base">
                        <p class="whitespace-pre-line">{{ $question->description }}</p>
                    </div>

                    <div class="mt-8 pt-6 border-t border-neutral-800/60">
                        <livewire:comment :commentable="$question"/>
                    </div>
                </div>
            </div>
        </div>

        {{-- SECCIÓN DE RESPUESTAS --}}
        <div class="flex items-center gap-3 mb-6 px-2">
            <h3 class="text-xl font-bold text-neutral-100 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                {{ $question->answers->count() }} {{ $question->answers->count() === 1 ? 'Respuesta' : 'Respuestas' }}
            </h3>
            <div class="h-px bg-neutral-800/80 flex-grow ml-4 rounded-full"></div>
        </div>

        <ul class="space-y-6">
            @foreach ($question->answers as $answer)
            <li class="bg-neutral-900/40 p-5 sm:p-6 rounded-2xl border border-neutral-800/50 hover:border-neutral-700/60 shadow-md hover:shadow-lg transition-all duration-300 group" wire:key="answer-item-{{ $answer->id }}">
                <div class="flex items-start gap-4 sm:gap-5">

                    {{-- Corazón de las respuestas --}}
                    <div class="pt-1 flex-shrink-0 opacity-80 group-hover:opacity-100 transition-opacity">
                        <livewire:heart :heartable="$answer" wire:key="heart-answer-{{ $answer->id }}"/>
                    </div>

                    <div class="flex-1 min-w-0">
                        {{-- CABECERA AUTOR DE RESPUESTA --}}
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-2.5">
                                <div class="w-6 h-6 rounded-full bg-neutral-800 flex items-center justify-center text-neutral-300 text-xs font-bold border border-neutral-700">
                                    {{ substr($answer->user->name, 0, 1) }}
                                </div>
                                <p class="text-sm font-semibold text-neutral-200">
                                    {{ $answer->user->name }}
                                </p>
                            </div>
                            <span class="text-xs text-neutral-500 font-medium bg-neutral-900/50 border border-neutral-800 px-2 py-0.5 rounded-md">
                                {{ $answer->created_at->diffForHumans() }}
                            </span>
                        </div>

                        {{-- CONTENIDO --}}
                        <div class="text-[15px] text-neutral-300 leading-relaxed whitespace-pre-line bg-neutral-950/30 p-4 rounded-xl border border-neutral-800/30">
                            {{ $answer->content }}
                        </div>

                        <div class="mt-4 pt-4 border-t border-neutral-800/40">
                            <livewire:comment :commentable="$answer" wire:key="comments-answer-{{ $answer->id }}"/>
                        </div>
                    </div>
                </div>
            </li>
            @endforeach
        </ul>

        {{-- FORMULARIO DE NUEVA RESPUESTA --}}
        <div class="mt-12 bg-neutral-900/50 border border-neutral-800 shadow-xl shadow-black/20 rounded-2xl p-6 md:p-8 relative overflow-hidden">
            {{-- Decoration background --}}
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-indigo-500 to-transparent opacity-50"></div>

            @auth
            <h3 class="text-xl font-bold text-neutral-100 mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                Contribuir con una respuesta
            </h3>

            <form action="{{ route('answers.store', $question) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="sr-only">Tu respuesta</label>
                    <textarea
                        name="content"
                        rows="5"
                        class="w-full p-4 bg-neutral-950/80 border border-neutral-700/60 rounded-xl text-neutral-100 placeholder-neutral-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all resize-y"
                        placeholder="Escribe aquí tu solución o respuesta aportando valor a la comunidad..."
                        required></textarea>

                    @error('content')
                        <span class="flex items-center gap-1 text-red-400 text-xs mt-2 font-medium">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-medium shadow-lg shadow-indigo-500/25 hover:shadow-indigo-500/40 transition-all duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-neutral-900">
                        Publicar Respuesta
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>
                </div>
            </form>
            @else
            <div class="flex flex-col items-center justify-center py-8 px-4 text-center">
                <div class="w-16 h-16 bg-neutral-800/80 rounded-full flex items-center justify-center mb-4 text-neutral-400 border border-neutral-700/50">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-neutral-200 mb-2">Únete a la discusión</h4>
                <p class="text-neutral-400 max-w-md mx-auto mb-6 text-sm">
                    Inicia sesión o crea una cuenta para poder compartir tus conocimientos y dejar una respuesta.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('login') }}" class="px-6 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-medium rounded-xl transition-colors shadow-lg shadow-indigo-500/20">
                        Iniciar Sesión
                    </a>
                </div>
            </div>
            @endauth
        </div>
    </div>
</x-forum.layouts.app>
