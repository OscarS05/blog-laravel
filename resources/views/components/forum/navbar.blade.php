<nav class="flex items-center justify-between h-16">
    <div>
        <a href="{{ route('home') }}" class="text-gray-900">
            <x-forum.logo />
        </a>
    </div>

    <div class="flex gap-4">
        <a href="{{ route('questions.index') }}" class="text-sm font-semibold text-gray-900">Foro</a>
        <a href="#" class="text-sm font-semibold text-gray-900">Blog</a>
    </div>

    <div class="flex items-center gap-4">
        @auth
            <span class="text-sm font-semibold text-gray-900">Welcome, {{ auth()->user()->name }}</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="cursor-pointer rounded-full bg-gray-950 px-2 py-1 text-sm font-medium text-white ">Log out</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-900">Log in &rarr;</a>
        @endauth
    </div>
</nav>
