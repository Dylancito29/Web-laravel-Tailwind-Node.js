<?php

use Livewire\Volt\Component;
use Illuminate\Database\Eloquent\Model; // Magic to accept ANY eloquent model
use Illuminate\Support\Facades\Auth;    // Access to current user's session

new class extends Component {
    /**
     * 🧩 THE HEARTABLE COMPONENT (Polymorphic Lego Piece)
     *
     * $heartable acts as a universal receiver.
     * Analogy: Think of it as a generic "USB-C port". It doesn't matter if you
     * plug in a Phone (Question), a Keyboard (Answer), or a Mouse (Comment).
     * As long as the model has the "hearts()" polymorphic relationship, it fits!
     */
    public Model $heartable;

    /**
     * 📊 REACTIVE STATE
     * Livewire automatically watches these variables. If we change them in PHP,
     * Livewire updates the HTML instantly without refreshing the page.
     */
    public int $heartsCount = 0;
    public bool $isHearted = false;

    /**
     * 🏗️ MOUNT() - The Component's Builder
     * This function runs EXACTLY ONCE when the browser first loads this component.
     * It prepares the initial numbers and checks if the user already clicked "like" in the past.
     */
    public function mount(Model $heartable)
    {
        $this->heartable = $heartable;

        // Count total hearts from the database using the polymorphic relationship
        $this->heartsCount = $heartable->hearts()->count();

        // 🚨 Note: Forcing ID '20' temporarily to bypass Auth logic during development.
        // In a real production app, use Auth::check() and Auth::id().
        $this->isHearted = $heartable->hearts()->where('user_id', 20)->exists();
    }

    /**
     * 🎛️ TOGGLE HEART - The "Switch"
     * This function is triggered by the HTML button using wire:click="toggleHeart"
     */
    public function toggleHeart()
    {
        // 🚨 Note: Authentication protection commented out for local development.
        // if (!Auth::check()){
        //     return $this->redirect('/login', navigate: true);
        // }

        $userId = 20; // Simulated user ID for testing

        // 1. Look in the DB: "Has User #20 already liked this specific model?"
        $existingHeart = $this->heartable->hearts()->where('user_id', $userId)->first();

        if ($existingHeart) {
            // Analogy: Returning the package.
            // The like exists, so we delete it (unlike), flip the visual switch and subtract 1.
            $existingHeart->delete();
            $this->isHearted = false;
            $this->heartsCount--;

        } else {
            // Analogy: Sending a new package.
            // Eloquent automatically attaches 'heartable_id' and 'heartable_type' behind the scenes!
            $this->heartable->hearts()->create([
                'user_id' => $userId
            ]);
            $this->isHearted = true;
            $this->heartsCount++;
        }
    }
}; ?>

<div class="flex items-center space-x-1">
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

    {{-- Mostramos el contador numérico del lado derecho del SVG --}}
</div>

