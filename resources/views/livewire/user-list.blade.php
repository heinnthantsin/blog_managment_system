<div class="p-6">
    <div class="grid grid-cols-1 text-center md:grid-cols-2 lg:grid-cols-3 gap-4">
       @foreach ($users as $user)
            <div class="p-4 border rounded-lg w-full min-h-fit bg-amber-200" wire:key="{{ $user->id }}">
                <h2 class="text-xl font-semibold">{{ $user->fullname }}</h2>
                <span class="italic"> ({{Str::limit(strip_tags($user->username)) }})</span>
                <p class="text-gray-600">Email: {{ $user->email }}</p>
                <p class="text-gray-600">Role: {{ ucfirst($user->role) }}</p>
                <p class="text-gray-600">Status: {{ ucfirst($user->status) }}</p>
                <p class="text-gray-600">Bio: {{ Str::limit(strip_tags($user->bio), 7) == "" ?? 'N/A' }}</p>
                <div class="mt-4">
                    <a href="{{ route('user.edit-form',$user->id) }}" class="text-blue-500 hover:underline mr-4">Edit</a>
                    <a href="{{ route('user.delete',$user->id) }}" class="text-red-500 hover:underline">Delete</a>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- {{ substr(strip_tags($post->body), 0, 500) }} --}}
