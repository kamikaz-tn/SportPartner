<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sport Partner</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#0a0a0a] text-white font-sans antialiased">

    <nav class="absolute top-0 left-0 right-0 z-20 flex items-center justify-between px-6 sm:px-10 py-5">
        <a href="/" class="text-lg font-bold tracking-widest">
            SPORT <span class="text-[#4da3ff]">PARTNER</span>
        </a>
        <div class="flex items-center gap-3 text-sm">
            @auth
                <a href="{{ url('/dashboard') }}" class="px-5 py-2 rounded-xl border border-[#333] hover:border-[#4da3ff] transition">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="px-5 py-2 rounded-xl border border-transparent hover:border-[#333] transition">Log in</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-5 py-2 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] transition">Register</a>
                @endif
            @endauth
        </div>
    </nav>

    <header class="relative h-screen flex flex-col justify-center items-center text-center px-5">
        <div class="absolute inset-0" style="background: radial-gradient(circle at center, rgba(0,123,255,0.2), transparent);"></div>

        <p class="relative z-10 tracking-[0.4em] text-[#4da3ff] text-xs uppercase">Premium Sports Lifestyle</p>

        <h1 class="relative z-10 text-5xl sm:text-6xl md:text-7xl font-bold mt-4">
            SPORT <span class="text-[#4da3ff]">PARTNER</span>
        </h1>

        <p class="relative z-10 max-w-xl mt-5 text-gray-400 leading-relaxed">
            Find gym partners, padel teammates, and fitness friends based on your goals, discipline, and lifestyle.
        </p>

        <div class="relative z-10 mt-8 flex flex-wrap justify-center gap-4">
            <a href="{{ Auth::check() ? url('/dashboard') : route('register') }}" class="px-7 py-3 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] transition">Get Started</a>
            <a href="#features" class="px-7 py-3 rounded-xl border border-[#333] hover:border-[#4da3ff] transition">Learn More</a>
        </div>
    </header>

    <section id="features" class="py-24 px-5 text-center">
        <h2 class="text-3xl sm:text-4xl font-semibold mb-14">Built For Modern Athletes</h2>

        <div class="flex justify-center gap-5 flex-wrap max-w-5xl mx-auto">
            <div class="bg-[#111] border border-[#222] rounded-2xl p-8 w-72 transition hover:-translate-y-2 hover:border-[#4da3ff]">
                <h3 class="text-lg font-semibold mb-2">Smart Matching</h3>
                <p class="text-gray-400 text-sm">Find compatible sports partners based on level and goals.</p>
            </div>
            <div class="bg-[#111] border border-[#222] rounded-2xl p-8 w-72 transition hover:-translate-y-2 hover:border-[#4da3ff]">
                <h3 class="text-lg font-semibold mb-2">Realtime Chat</h3>
                <p class="text-gray-400 text-sm">Talk instantly and organize your sessions easily.</p>
            </div>
            <div class="bg-[#111] border border-[#222] rounded-2xl p-8 w-72 transition hover:-translate-y-2 hover:border-[#4da3ff]">
                <h3 class="text-lg font-semibold mb-2">Nearby Sports</h3>
                <p class="text-gray-400 text-sm">Discover gyms, padel courts, and running spots near you.</p>
            </div>
        </div>
    </section>

    <section class="bg-[#050505] py-28 px-5 text-center">
        <h2 class="text-4xl sm:text-5xl font-semibold mb-5">Never Train Alone Again</h2>
        <p class="text-gray-400 mb-8">Join a new generation of athletes built on discipline and connection.</p>
        <a href="{{ Auth::check() ? url('/dashboard') : route('register') }}" class="inline-block px-7 py-3 rounded-xl bg-[#4da3ff] hover:bg-[#2f8fff] transition">Join Soon</a>
    </section>

    <footer class="text-center py-8 text-gray-600 text-sm border-t border-[#111]">
        &copy; {{ date('Y') }} Sport Partner &mdash; Built for athletes
    </footer>

</body>
</html>
