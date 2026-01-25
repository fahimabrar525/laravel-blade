<nav class="bg-white shadow-sm">
    <div class="max-w-4xl mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <a id="site-title" href="/" class="text-xl font-bold text-indigo-600">Portfolio</a>
            <div class="space-x-6">
                <a href="/" class="{{ request()->routeIs('home')?'text-indigo-600 font-semibold':'' }}">Home</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about')?'text-indigo-600 font-semibold':'' }}">About</a>
                <a href="{{ route('projects') }}" class="{{ request()->routeIs('projects')?'text-indigo-600 font-semibold':'' }}">Projects</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact')?'text-indigo-600 font-semibold':'' }}">Contact</a>
            </div>
        </div>
    </div>
</nav>

