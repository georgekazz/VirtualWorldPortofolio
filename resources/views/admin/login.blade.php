@extends('layouts.admin')
@section('title', 'Admin Login | AR_edutainment')

@section('content')
<form method="POST" action="{{ route('admin.login.store') }}" class="max-w-md mx-auto mt-6 rounded-2xl border border-white/10 bg-slate-900 p-6 sm:p-8 space-y-5">
    @csrf
    <h1 class="text-2xl font-bold text-center text-purple-400">Σύνδεση Διαχειριστή</h1>
    <label class="block">Email
        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="mt-1 w-full rounded-lg bg-slate-800 border border-white/10 px-4 py-2">
    </label>
    <label class="block">Κωδικός
        <input type="password" name="password" required autocomplete="current-password" class="mt-1 w-full rounded-lg bg-slate-800 border border-white/10 px-4 py-2">
    </label>
    <button class="w-full rounded-lg bg-purple-600 hover:bg-purple-700 py-2.5 font-semibold">Σύνδεση</button>
    <p class="text-sm text-center text-slate-500">Είσοδος μόνο για εξουσιοδοτημένους χρήστες.</p>
</form>
@endsection
