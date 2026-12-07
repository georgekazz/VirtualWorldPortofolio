@extends('layouts.app')
@section('title', 'Projects | AR_edutainment')

@section('content')
<h1 class="text-3xl sm:text-4xl font-bold text-center text-purple-400 mb-8">Projects</h1>

<label for="searchInput" class="sr-only">Αναζήτηση</label>
<input type="search" id="searchInput" placeholder="Αναζήτηση με τίτλο ή όνομα φοιτητή..."
       class="block w-full max-w-xl mx-auto rounded-xl border border-white/10 bg-slate-900 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-500">

<div class="mt-4 mb-4 grid grid-cols-2 lg:grid-cols-4 gap-3">
    @foreach ([
        'education' => ['Εκπαιδευτικό Επίπεδο', 'education_level'],
        'class' => ['Τάξη', 'class_level'],
        'year' => ['Έτος', 'year'],
        'type' => ['Τύπος Project', 'project_type'],
    ] as $key => [$label, $column])
        <select data-filter="{{ $key }}" aria-label="{{ $label }}" class="w-full min-w-0 rounded-xl border border-white/10 bg-slate-900 px-3 py-2 text-sm">
            <option value="">{{ $label }}</option>
            @php
                $values = $projects->pluck($column)->unique()->filter();
                $values = $key === 'year' ? $values->sortDesc() : $values->sort();
            @endphp
            @foreach ($values as $value)
                <option value="{{ $value }}">{{ $value }}</option>
            @endforeach
        </select>
    @endforeach
</div>

<p id="count" class="mb-4 text-sm text-slate-400" aria-live="polite"></p>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach ($projects as $project)
        <a href="{{ route('projects.show', $project) }}"
           class="project-card group flex flex-col overflow-hidden rounded-2xl border border-white/10 bg-slate-900 hover:border-purple-500 hover:-translate-y-1 transition"
           data-search="{{ $project->title }} {{ $project->author_name }} {{ $project->author_last_name }}"
           data-education="{{ $project->education_level }}" data-class="{{ $project->class_level }}"
           data-year="{{ $project->year }}" data-type="{{ $project->project_type }}">
            @if ($project->thumbnail)
                <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="" loading="lazy" class="w-full aspect-video object-cover">
            @else
                <div class="w-full aspect-video bg-slate-800 grid place-items-center text-slate-500">Χωρίς εικόνα</div>
            @endif
            <div class="flex flex-col flex-1 p-5">
                <h2 class="text-xl font-semibold group-hover:text-purple-300 break-words">{{ $project->title }}</h2>
                @if ($project->author_name)
                    <p class="mt-1 text-sm text-purple-300">{{ $project->author_name }}</p>
                @endif
                <p class="mt-3 mb-4 text-slate-400 text-sm line-clamp-3">{{ $project->short_description }}</p>
                <div class="mt-auto">@include('partials.tags')</div>
            </div>
        </a>
    @endforeach
</div>

<p id="empty" class="hidden py-16 text-center text-slate-400">Δεν βρέθηκαν projects.</p>
<div id="pagination" class="flex flex-wrap justify-center gap-2 mt-10"></div>
@endsection

@push('scripts')
<script>
    const perPage = 12;
    const cards = [...document.querySelectorAll('.project-card')];
    const search = document.getElementById('searchInput');
    const filters = [...document.querySelectorAll('[data-filter]')];
    const pagination = document.getElementById('pagination');

    // Αναζήτηση χωρίς διάκριση κεφαλαίων και τόνων
    const normalize = s => s.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase().replace(/ς/g, 'σ').trim();

    function show(page = 1) {
        const words = normalize(search.value).split(/\s+/);
        const matches = cards.filter(card =>
            words.every(w => normalize(card.dataset.search).includes(w)) &&
            filters.every(f => !f.value || card.dataset[f.dataset.filter] === f.value));
        const pages = Math.ceil(matches.length / perPage);

        cards.forEach(card => card.style.display = 'none');
        matches.slice((page - 1) * perPage, page * perPage).forEach(card => card.style.display = '');

        document.getElementById('count').textContent = `${matches.length} αποτελέσματα`;
        document.getElementById('empty').classList.toggle('hidden', matches.length > 0);

        pagination.innerHTML = '';
        for (let i = 1; pages > 1 && i <= pages; i++) {
            const button = document.createElement('button');
            button.textContent = i;
            button.className = 'w-10 h-10 rounded-lg ' + (i === page ? 'bg-purple-600' : 'bg-slate-800 hover:bg-slate-700');
            button.onclick = () => { show(i); scrollTo({ top: 0 }); };
            pagination.appendChild(button);
        }
    }

    search.addEventListener('input', () => show());
    filters.forEach(f => f.addEventListener('change', () => show()));
    show();
</script>
@endpush
