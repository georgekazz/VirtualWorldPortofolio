<!DOCTYPE html>
<html lang="el" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AR_edutainment')</title>
    <link rel="icon" href="{{ asset('img/logo-img.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Instrument Sans', sans-serif;
        }
    </style>
    @stack('head')
</head>

<body class="min-h-screen flex flex-col bg-slate-950 text-slate-100 antialiased">
    @hasSection('background')
        @yield('background')
    @else
        <canvas id="bg" class="fixed inset-0 w-full h-full -z-10 opacity-40 pointer-events-none"
            aria-hidden="true"></canvas>
    @endif

    @php
        $nav = [
            ['Αρχική', 'home', 'home'],
            ['Projects', 'projects.index', 'projects.*'],
            ['Ομάδα', 'contact', 'contact'],
            ['Σχετικά', 'about', 'about'],
        ];
    @endphp

    <header class="sticky top-0 z-30 border-b border-white/10 bg-slate-950/80 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-lg font-bold hover:text-purple-400 transition">AR<span
                    class="text-purple-400">_edutainment</span></a>

            <nav class="hidden md:flex gap-1">
                @foreach ($nav as [$label, $name, $pattern])
                    <a href="{{ route($name) }}" @if(request()->routeIs($pattern)) aria-current="page" @endif
                        class="px-4 py-2 rounded-full text-sm font-medium transition {{ request()->routeIs($pattern) ? 'bg-purple-600 text-white' : 'text-slate-300 hover:bg-white/10' }}">{{ $label }}</a>
                @endforeach
            </nav>

            <button id="menu-button" type="button" class="md:hidden p-2 rounded-lg hover:bg-white/10" aria-label="Μενού"
                aria-expanded="false" aria-controls="mobile-menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                    stroke-linecap="round">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <nav id="mobile-menu" class="hidden md:hidden px-4 pb-4 space-y-1">
            @foreach ($nav as [$label, $name, $pattern])
                <a href="{{ route($name) }}"
                    class="block px-4 py-3 rounded-lg {{ request()->routeIs($pattern) ? 'bg-purple-600' : 'text-slate-300 hover:bg-white/10' }}">{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-14">
        @yield('content')
    </main>

    <footer class="border-t border-white/10 py-6 px-4 text-center text-sm text-slate-500">
        &copy; {{ date('Y') }} AR_edutainment · Δημιουργία: Γιώργος-Χριστόφορος Καζλάρης
    </footer>

    <script>
        const menuButton = document.getElementById('menu-button');
        menuButton.addEventListener('click', () => {
            const hidden = document.getElementById('mobile-menu').classList.toggle('hidden');
            menuButton.setAttribute('aria-expanded', String(!hidden));
        });

        // Ελαφρύ φόντο δικτύου (χωρίς three.js)
        (() => {
            const canvas = document.getElementById('bg');
            if (!canvas) return; // η σελίδα έχει δικό της φόντο
            const ctx = canvas.getContext('2d');
            const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
            let w, h, nodes;
            function reset() {
                w = canvas.width = innerWidth; h = canvas.height = innerHeight;
                nodes = Array.from({ length: Math.min(70, Math.floor(w / 20)) }, () => ({
                    x: Math.random() * w, y: Math.random() * h,
                    vx: (Math.random() - .5) * .4, vy: (Math.random() - .5) * .4,
                }));
            }
            function draw() {
                ctx.clearRect(0, 0, w, h);
                nodes.forEach((a, i) => {
                    for (const b of nodes.slice(i + 1)) {
                        const d = Math.hypot(a.x - b.x, a.y - b.y);
                        if (d < 130) {
                            ctx.strokeStyle = `rgba(168,85,247,${1 - d / 130})`;
                            ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
                        }
                    }
                    ctx.fillStyle = '#a855f7';
                    ctx.beginPath(); ctx.arc(a.x, a.y, 2, 0, Math.PI * 2); ctx.fill();
                    a.x += a.vx; a.y += a.vy;
                    if (a.x < 0 || a.x > w) a.vx *= -1;
                    if (a.y < 0 || a.y > h) a.vy *= -1;
                });
                if (!still) requestAnimationFrame(draw);
            }
            addEventListener('resize', () => { reset(); if (still) draw(); });
            reset(); draw();
        })();
    </script>
    @stack('scripts')
</body>

</html>