<div>
        <input type="text" wire:model="searchTerm" placeholder="Search..." class="w-full border border-gray-300 rounded-md p-2" />
        <button wire:click=" " class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">Search</button>
    <div class="mt-4">
        <h3 class="text-lg font-semibold mb-2">Search Results for "{{ $results }}"</h3>
    </div>
</div>
