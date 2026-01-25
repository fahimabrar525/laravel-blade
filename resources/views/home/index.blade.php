@extends('home.layout')

@section('content')
    <main class="max-w-4xl mx-auto px-4 py-8">
        <!-- Hero Section -->
        <div class="text-center py-16">
            <div class="mb-6">
                <div class="w-32 h-32 bg-indigo-100 rounded-full mx-auto flex items-center justify-center">
                    <span class="text-4xl">👨‍💻</span>
                </div>
            </div>
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Hi, I'm John Doe</h1>

            @if($stack=='python')
            <p class="text-xl text-gray-600 mb-8">Web Developer & Django Enthusiast</p>
            @elseif($stack=='laravel')
            <p class="text-xl text-gray-600 mb-8">Web Developer & Laravel Enthusiast</p>
            @elseif($stack=='fullstack')
            <p class="text-xl text-gray-600 mb-8">Full Stack Developer</p>
            @else
            <p class="text-xl text-gray-600 mb-8">Web Developer</p>
            @endif

            <p class="text-gray-500 max-w-xl mx-auto mb-8">
                I build beautiful, functional websites using modern technologies.
                Passionate about clean code and great user experiences.
            </p>
            <div class="space-x-4">
                <a id="work" href="/projects/" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">View My Work</a>
                @if ($cb)
                <a href="/contact/" class="border border-indigo-600 text-indigo-600 px-6 py-2 rounded-lg hover:bg-indigo-50">Contact Me</a>
                @endif
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-3 gap-6 mt-12">
            <div class="bg-white p-6 rounded-lg shadow-sm text-center">
                <p class="text-3xl font-bold text-indigo-600">3+</p>
                <p class="text-gray-500">Years Experience</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm text-center">
                <p class="text-3xl font-bold text-indigo-600">50+</p>
                <p class="text-gray-500">Projects Done</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-sm text-center">
                <p class="text-3xl font-bold text-indigo-600">30+</p>
                <p class="text-gray-500">Happy Clients</p>
            </div>
        </div>

        <div>
            <!-- <img src="/images/fireworks.avif" width="600" height="auto" alt=""> -->
        </div>
    </main>
@endsection