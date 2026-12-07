@extends('layouts.admin')
@section('title', 'Επεξεργασία Project')

@section('content')
<a href="{{ route('admin.dashboard') }}" class="text-purple-400 hover:underline">← Πίσω στη λίστα</a>
<h1 class="my-5 text-3xl font-bold text-purple-400">Επεξεργασία Project</h1>
<form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data"
      class="space-y-5 rounded-2xl border border-white/10 bg-slate-900 p-6">
    @csrf
    @method('PUT')
    @include('admin.projects._form')
    <button class="w-full rounded-lg bg-purple-600 hover:bg-purple-700 py-3 font-semibold">Αποθήκευση Αλλαγών</button>
</form>
@endsection
