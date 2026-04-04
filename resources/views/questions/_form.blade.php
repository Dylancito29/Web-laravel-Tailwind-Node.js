<div class="mb-5 group">
    <label class="block text-sm font-medium text-neutral-400 mb-2 transition-colors group-focus-within:text-indigo-400">Título</label>
    <div class="relative">
        <input type="text" name="title"
               class="w-full p-3 pl-4 bg-neutral-950/50 border border-neutral-800 rounded-xl text-neutral-100 placeholder-neutral-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300"
               placeholder="Ej: ¿Cómo crear un controlador resource en Laravel?"
               value="{{ old('title', $question->title ?? '') }}" />

        @error('title')
            <div class="absolute -bottom-6 left-0 flex items-center gap-1 text-red-400 text-xs mt-1">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                <span>{{ $message }}</span>
            </div>
        @enderror
    </div>
</div>

<div class="mb-5 group mt-8">
    <label class="block text-sm font-medium text-neutral-400 mb-2 transition-colors group-focus-within:text-indigo-400">Categoría</label>
    <div class="relative">
        <select name="category_id" class="w-full p-3 pl-4 pr-10 bg-neutral-950/50 border border-neutral-800 rounded-xl text-neutral-100 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 appearance-none transition-all duration-300 cursor-pointer">
            <option value="" disabled class="text-neutral-500">Seleccione una categoría o tecnología</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($category->id == old('category_id', $question->category_id ?? null)) class="bg-neutral-900">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none text-neutral-400 group-focus-within:text-indigo-400 transition-colors">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
        </div>

        @error('category_id')
            <div class="absolute -bottom-6 left-0 flex items-center gap-1 text-red-400 text-xs mt-1">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                <span>{{ $message }}</span>
            </div>
        @enderror
    </div>
</div>

<div class="mb-6 group mt-8">
    <label class="block text-sm font-medium text-neutral-400 mb-2 transition-colors group-focus-within:text-indigo-400">Descripción o código (soporte Markdown)</label>
    <div class="relative group">
        <textarea name="description" rows="8"
                  class="w-full p-4 bg-neutral-950/50 border border-neutral-800 rounded-xl text-neutral-100 placeholder-neutral-600 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all duration-300 resize-y min-h-[150px]"
                  placeholder="Detalla tu duda, pega mensaje de errores y explica qué has intentado hasta ahora...">{{ old('description', $question->description ?? '') }}</textarea>

        @error('description')
            <div class="absolute -bottom-6 left-0 flex items-center gap-1 text-red-400 text-xs mt-1">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
                <span>{{ $message }}</span>
            </div>
        @enderror
    </div>
</div>
