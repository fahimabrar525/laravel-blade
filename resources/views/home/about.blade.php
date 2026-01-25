@extends('home.layout')

@section('title','About Me - Portfolio')

@section('content')
    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 py-8">
        <div class="max-w-2xl">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">About Me</h1>

            <div class="bg-white p-8 rounded-lg shadow-sm mb-8">
                <p class="text-gray-600 mb-4">
                    Hello! I'm a passionate web developer with a love for creating elegant solutions
                    to complex problems. I specialize in Python and Django development.
                </p>
                <p class="text-gray-600 mb-4">
                    When I'm not coding, you can find me exploring new technologies,
                    contributing to open source, or enjoying a good cup of coffee.
                </p>
                <p class="text-gray-600">
                    I believe in writing clean, maintainable code and following best practices
                    to deliver high-quality applications.
                </p>
            </div>

            <h2 class="text-2xl font-bold text-gray-900 mb-4">Skills</h2>

            <div class="grid grid-cols-2 gap-4">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-semibold text-gray-900 mb-2">Backend</h3>
                    <ul class="text-gray-600 space-y-1">
                        <!-- @foreach($bt as $skill)
                        <li> {{ $loop->iteration }} - {{ $skill }}</li>
                        @endforeach -->
                        @forelse($bt as $skill)
                        <li> {{ $loop->iteration }} - {{ $skill }}</li>
                        @empty
                        <li>No backend skills listed.</li>
                        @endforelse

                    </ul>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <h3 class="font-semibold text-gray-900 mb-2">Frontend</h3>
                    <ul class="text-gray-600 space-y-1">
                        <!-- @foreach($ft as $skill)
                        <li>{{ $loop->iteration }} - {{ $skill }}</li>
                        @endforeach -->

                        @forelse($ft as $skill)
                        <li> {{ $loop->iteration }} - {{ $skill }}</li>
                        @empty
                        <li>No backend skills listed.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </main>

@endsection

@push('styles')
<style>
    h1{
        color: red;
    }
</style>
@endpush


@push('scripts')
<script>
    console.log('About Me Page Loaded');
</script>
@endpush