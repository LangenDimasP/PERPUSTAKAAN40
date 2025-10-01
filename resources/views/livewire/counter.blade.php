<div class="flex items-center gap-4">
    <button 
        wire:click="decrement"
        wire:loading.attr="disabled"
        wire:target="decrement"
        class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 transition-colors">
        <span wire:loading.remove wire:target="decrement">-</span>
        <span wire:loading wire:target="decrement">...</span>
    </button>

    <span wire:loading.class="opacity-50">{{ $count }}</span>

    <button 
        wire:click="increment"
        wire:loading.attr="disabled"
        wire:target="increment"
        class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition-colors">
        <span wire:loading.remove wire:target="increment">+</span>
        <span wire:loading wire:target="increment">...</span>
    </button>
</div>