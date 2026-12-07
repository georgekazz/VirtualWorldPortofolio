@extends('layouts.app')

@section('content')
<section class="text-center py-10 sm:py-20">
    <h1 class="text-3xl sm:text-5xl lg:text-6xl font-bold leading-tight break-words">
        Καλώς ήρθες στο <br class="hidden sm:block">
        <span class="bg-gradient-to-r from-purple-400 to-fuchsia-400 bg-clip-text text-transparent">AR_edutainment</span>
    </h1>
    <p class="mt-6 max-w-2xl mx-auto text-base sm:text-xl text-slate-300 leading-relaxed">
        Εδώ θα βρείτε τα έργα Επαυξημένης Πραγματικότητας που έχουν υλοποιηθεί μέχρι σήμερα στα πλαίσια
        Πτυχιακών/Διπλωματικών. Όλη αυτή τη δημιουργική προσπάθεια επιμελείται ο καθηγητής
        <strong>Ευκλείδης Κεραμόπουλος</strong>.
    </p>
    <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">
        <a href="{{ route('projects.index') }}" class="px-6 py-3 rounded-xl bg-purple-600 hover:bg-purple-700 font-semibold shadow-lg shadow-purple-900/50 transition">Δείτε τα Projects →</a>
        <a href="{{ route('about') }}" class="px-6 py-3 rounded-xl border border-white/20 hover:bg-white/10 font-semibold transition">Σχετικά</a>
    </div>
</section>
@endsection

@push('scripts')
<canvas id="cursor-trail" class="pointer-events-none fixed inset-0 w-full h-full z-50" aria-hidden="true"></canvas>
<script>
    (() => {
        const canvas = document.getElementById('cursor-trail');
        const ctx = canvas.getContext('2d');
        const trail = [];
        const maxTrailLength = 10;

        const resize = () => {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        };
        window.addEventListener('resize', resize);
        resize();

        document.addEventListener('mousemove', (e) => {
            trail.push({ x: e.clientX, y: e.clientY });
            if (trail.length > maxTrailLength) trail.shift();
        });

        function animateCursorTrail() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            for (let i = 0; i < trail.length - 1; i++) {
                ctx.beginPath();
                ctx.strokeStyle = `rgba(127, 0, 255, ${i / trail.length})`;
                ctx.lineWidth = 2;
                ctx.moveTo(trail[i].x, trail[i].y);
                ctx.lineTo(trail[i + 1].x, trail[i + 1].y);
                ctx.stroke();
            }

            requestAnimationFrame(animateCursorTrail);
        }

        animateCursorTrail();
    })();
</script>
@endpush