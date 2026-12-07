@extends('layouts.admin')
@section('title', 'Admin Dashboard | AR_edutainment')

@section('content')
<h1 class="text-3xl font-bold text-purple-400 mb-6">Διαχείριση Έργων</h1>

<details class="mb-10 rounded-2xl border border-white/10 bg-slate-900" @if($errors->any()) open @endif>
    <summary class="cursor-pointer select-none px-6 py-4 font-semibold">+ Προσθήκη Νέου Project</summary>
    <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5 border-t border-white/10 p-6">
        @csrf
        @include('admin.projects._form', ['project' => null])
        <button class="w-full rounded-lg bg-purple-600 hover:bg-purple-700 py-3 font-semibold">Αποθήκευση Project</button>
    </form>
</details>

<h2 class="text-xl font-semibold text-purple-300 mb-4">Υπάρχοντα Projects</h2>
<ul class="space-y-3">
    @forelse ($projects as $project)
        <li class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-white/10 bg-slate-900 p-4">
            <div class="min-w-0">
                <p class="font-semibold break-words">{{ $project->title }}</p>
                <p class="text-sm text-slate-400">
                    #{{ $project->id }} · {{ $project->author_name ?: 'Χωρίς όνομα φοιτητή' }} ·
                    {{ $project->files_count }} αρχεία · {{ $project->created_at->format('d/m/Y') }}
                </p>
            </div>
            <div class="flex gap-2 shrink-0 text-sm">
                <a href="{{ route('admin.projects.edit', $project) }}" class="rounded-lg bg-slate-700 hover:bg-slate-600 px-4 py-2">Επεξεργασία</a>
                <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
                      onsubmit="return confirm('Είσαι σίγουρος ότι θέλεις να διαγράψεις αυτό το project;');">
                    @csrf
                    @method('DELETE')
                    <button class="rounded-lg bg-red-600 hover:bg-red-500 px-4 py-2">Διαγραφή</button>
                </form>
            </div>
        </li>
    @empty
        <li class="py-6 text-center text-slate-400">Δεν υπάρχουν projects.</li>
    @endforelse
</ul>
<div class="mt-6">{{ $projects->links() }}</div>
@endsection
