<div class="flex items-center justify-center sm:text-lg md:text-xl lg:text-3xl xl:text-5xl p-4">
    <button wire:click="increment" class="px-4 py-2 bg-blue-500 text-white rounded">+</button>
    <span class="mx-4  text-red-400">{{ $count }}</span>
    <button wire:click="decrement" class="px-4 py-2 bg-red-400 md:bg-yellow-700 sm:bg-yellow-400 xl:bg-yellow-900 text-white rounded  ">-</button>

    @if(session()->has('error'))
        <div class="mt-4 p-2 bg-green-200 text-green-800 rounded">
            {{ session('error') }}
        </div>
    @endif  
</div>
