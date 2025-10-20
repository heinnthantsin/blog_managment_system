<header class=" sticky top-0 z-30 bg-gray-300 shadow-md">
    <nav class="p-4">
    <ul class="list-none h-fit flex justify-around text-gray-700 align-items-center">
        <a href="{{ url('/') }}" class="text-2xl font-extrabold">Blog</a>
        <li><a href="{{ url('/') }}" class="{{ isActive('/')}}">Home</a></li>
        <li><a href="{{ url('/dashboard') }}" class="{{isActive('dashboard')}}">Dashboard</a></li>
        <li><a href="{{ route('user.create-form') }}" class="{{ isActive('create') }} border-2 border-amber-300 p-2 rounded-xl text-black font-bold">+ Login</a></li>
    </ul>
    </nav>
</header>
