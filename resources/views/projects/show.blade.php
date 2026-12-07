@extends('layouts.app')
@section('title', $project->title . ' | AR_edutainment')

@push('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.css">
@endpush

@section('content')
<article class="max-w-4xl mx-auto">
    <a href="{{ route('projects.index') }}" class="text-purple-400 hover:underline">&larr; Πίσω στα Projects</a>

    <h1 class="mt-5 text-3xl sm:text-4xl font-bold break-words">{{ $project->title }}</h1>
    @if ($project->author_name)
        <p class="mt-2 text-lg text-slate-300">Εκπόνηση: <strong class="text-purple-300">{{ $project->author_name }}</strong></p>
    @endif
    <div class="mt-4">@include('partials.tags')</div>

    @if ($project->thumbnail)
        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="{{ $project->title }}" class="mt-8 w-full max-h-[28rem] object-cover rounded-2xl">
    @endif

    <div class="mt-8 rounded-2xl border border-white/10 bg-slate-900/80 p-6 text-slate-300 leading-relaxed whitespace-pre-line break-words">{{ $project->full_description }}</div>

    @if ($project->files->isNotEmpty())
        <h2 class="mt-10 mb-4 text-2xl font-semibold text-purple-300">Αρχεία</h2>
        <ul class="space-y-3">
            @foreach ($project->files as $file)
                <li>
                    <a href="{{ route('projects.files.download', [$project, $file]) }}"
                       class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 rounded-xl border border-white/10 bg-slate-900 p-4 hover:border-purple-500 transition">
                        <span class="break-all">{{ $file->original_name }}</span>
                        <span class="shrink-0 text-sm text-purple-300">{{ $file->readable_size }} · Λήψη ↓</span>
                    </a>
                </li>
            @endforeach
        </ul>
    @endif

    @if ($project->screenshots)
        <h2 class="mt-10 mb-4 text-2xl font-semibold text-purple-300">Screenshots</h2>
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($project->screenshots as $screenshot)
                <a data-fancybox="gallery" href="{{ asset('storage/' . $screenshot) }}" class="overflow-hidden rounded-xl">
                    <img src="{{ asset('storage/' . $screenshot) }}" alt="Screenshot" loading="lazy" class="w-full aspect-video object-cover hover:scale-105 transition-transform">
                </a>
            @endforeach
        </div>
    @endif

    @php
        $links = array_values(array_filter($project->links, fn ($l) => preg_match('#^https?://#i', trim($l))));
    @endphp
    @if ($links)
        <h2 class="mt-10 mb-4 text-2xl font-semibold text-purple-300">Σύνδεσμοι</h2>
        <div class="flex flex-wrap gap-3">
            @foreach ($links as $link)
                <a href="{{ trim($link) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg bg-purple-600 hover:bg-purple-700 px-4 py-2 font-medium">
                    {{ parse_url(trim($link), PHP_URL_HOST) ?: 'Σύνδεσμος' }} ↗
                </a>
            @endforeach
        </div>
    @endif
</article>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5/dist/fancybox/fancybox.umd.js"></script>
    <script>Fancybox.bind('[data-fancybox]');</script>
@endpush
