<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin | AR_edutainment')</title>
    <link rel="icon" href="{{ asset('img/logo-img.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <nav class="border-b border-white/10 bg-slate-900">
        <div class="max-w-5xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ auth('admin')->check() ? route('admin.dashboard') : route('home') }}" class="font-bold text-purple-400">AR_edutainment Admin</a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('home') }}" class="hover:text-purple-300">Προβολή site</a>
                @auth('admin')
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button class="text-red-400 hover:text-red-300">Αποσύνδεση</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8">
        @if (session('success'))
            <div class="mb-6 rounded-lg bg-green-600/20 border border-green-500 p-3">{{ session('success') }}</div>
        @endif
        @if (session('error') || $errors->any())
            <div class="mb-6 rounded-lg bg-red-600/20 border border-red-500 p-3" role="alert">
                @if (session('error')) <p>{{ session('error') }}</p> @endif
                @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
