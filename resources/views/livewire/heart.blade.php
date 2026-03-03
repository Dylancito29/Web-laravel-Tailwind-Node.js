<?php

use Livewire\Volt\Component;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

new class extends Component {
    /**
     * The model instance that can receive hearts (Polymorphic relationship).
     * This acts as a universal receiver for Question, Answer, or Comment models.
     *
     * @var Model
     */
    public Model $heartable;

    /**
     * The total number of hearts for the given model.
     * Automatically watched by Livewire to reactively update the UI.
     *
     * @var int
     */
    public int $heartsCount = 0;

    /**
     * Indicates whether the currently authenticated user has hearted the model.
     *
     * @var bool
     */
    public bool $isHearted = false;

    /**
     * Initialize the component.
     * Runs once when the component is mounted, setting the initial properties states.
     *
     * @param Model $heartable
     * @return void
     */
    public function mount(Model $heartable)
    {
        $this->heartable = $heartable;

        // Retrieve preloaded hearts count from relation or execute query
        $this->heartsCount = $heartable->hearts()->count();

        // Check if the authenticated user has already hearted the entity
        if (Auth::check()) {
            $this->isHearted = $heartable->hearts()->where('user_id', Auth::id())->exists();
        }
    }

    /**
     * Toggle the heart status.
     * Executed when the user clicks the heart button via `wire:click`.
     *
     * @return void
     */
    public function toggleHeart()
    {
        if (!Auth::check()){
            return $this->redirect(route('login'), navigate: true);
        }

        $userId = Auth::id();

        // Look for an existing heart record by the user on this specific model
        $existingHeart = $this->heartable->hearts()->where('user_id', $userId)->first();

        if ($existingHeart) {
            // Heart exists, delete it (unlike) and update counters
            $existingHeart->delete();
            $this->isHearted = false;
            $this->heartsCount--;
        } else {
            // No heart found, create a new record automatically linking polymorphic types
            $this->heartable->hearts()->create([
                'user_id' => $userId
            ]);
            $this->isHearted = true;
            $this->heartsCount++;
        }
    }
}; ?>

<div class="flex items-center space-x-1">
    @auth
    {{-- La etiqueta button previene salto de página y wire:click ejecuta el código PHP --}}
    <button wire:click="toggleHeart" class="focus:outline-none transition-transform duration-200 transform hover:scale-110 cursor-pointer">

        @if ($isHearted)
            {{-- Usuario dio like: Corazón Relleno Red --}}
            <svg class="w-6 h-6 text-red-500 dark:text-red-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
            <path d="m12.75 20.66 6.184-7.098c2.677-2.884 2.559-6.506.754-8.705-.898-1.095-2.206-1.816-3.72-1.855-1.293-.034-2.652.43-3.963 1.442-1.315-1.012-2.678-1.476-3.973-1.442-1.515.04-2.825.76-3.724 1.855-1.806 2.201-1.915 5.823.772 8.706l6.183 7.097c.19.216.46.34.743.34a.985.985 0 0 0 .743-.34Z"/>
            </svg>

            <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
                {{ $heartsCount }}
            </span>
        @else
            {{-- Usuario NO dio like: Contorno Grisáceo --}}
            <svg class="w-6 h-6 text-red-700 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12.01 6.001C6.5 1 1 8 5.782 13.001L12.011 20l6.23-7C23 8 17.5 1 12.01 6.002Z"/>
            </svg>

        @endif

    </button>
    @else
    {{-- Usuario NO autenticado: Corazón Grisáceo sin botón --}}
    <svg class="w-6 h-6 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
    </svg>
    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
        {{ $heartsCount }}
    </span>
    @endauth

    {{-- Mostramos el contador numérico del lado derecho del SVG --}}
</div>

