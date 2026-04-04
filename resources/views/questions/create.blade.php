<x-forum.layouts.app>
    <div class="max-w-2xl mx-auto py-10">
        <form action="{{ route('questions.store') }}" method="POST" class="bg-neutral-900/50 backdrop-blur-sm border border-neutral-800 rounded-2xl shadow-xl shadow-black/20 p-8 transition-all hover:shadow-indigo-500/5 hover:border-neutral-700/50">
            @csrf

            <div class="flex items-center gap-3 mb-8 pb-4 border-b border-neutral-800">
                <div class="p-2 bg-indigo-500/10 text-indigo-400 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h1 class="text-2xl font-bold text-neutral-100 tracking-tight">Hacer una Pregunta</h1>
            </div>

            <div class="space-y-6">
                @include('questions._form')
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="inline-flex items-center justify-center px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-medium shadow-lg shadow-indigo-500/30 hover:shadow-indigo-500/50 transition-all duration-300 transform hover:-translate-y-0.5 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 focus:ring-offset-neutral-900 w-full sm:w-auto">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Publicar Pregunta
                </button>
            </div>
        </form>
    </div>
</x-forum.layouts.app>
