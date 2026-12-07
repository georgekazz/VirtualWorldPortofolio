@php
    use App\Http\Controllers\Admin\AdminProjectController as C;
    $input = 'mt-1 w-full rounded-lg border border-white/10 bg-slate-800 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500';
    $file = 'mt-1 w-full text-sm file:mr-3 file:rounded-md file:border-0 file:bg-purple-600 file:px-4 file:py-2 file:text-white';
    $links = old('links', $project?->links ?? []) ?: [''];
@endphp

<label class="block">Τίτλος
    <input type="text" name="title" required value="{{ old('title', $project?->title) }}" class="{{ $input }}">
</label>

<div class="grid sm:grid-cols-2 gap-4">
    <label class="block">Όνομα φοιτητή
        <input type="text" name="author_first_name" required value="{{ old('author_first_name', $project?->author_first_name) }}" class="{{ $input }}">
    </label>
    <label class="block">Επώνυμο φοιτητή
        <input type="text" name="author_last_name" required value="{{ old('author_last_name', $project?->author_last_name) }}" class="{{ $input }}">
    </label>
</div>

<label class="block">Σύντομη Περιγραφή
    <textarea name="short_description" rows="2" required maxlength="500" class="{{ $input }}">{{ old('short_description', $project?->short_description) }}</textarea>
</label>

<label class="block">Πλήρης Περιγραφή
    <textarea name="full_description" rows="6" required class="{{ $input }}">{{ old('full_description', $project?->full_description) }}</textarea>
</label>

<div class="grid sm:grid-cols-2 gap-4">
    @foreach ([
        'education_level' => ['Επίπεδο Εκπαίδευσης', C::EDUCATION_LEVELS],
        'class_level' => ['Τάξη', C::CLASS_LEVELS],
        'year' => ['Χρονιά', range((int) date('Y'), 2012)],
        'project_type' => ['Τύπος Έργου', C::PROJECT_TYPES],
    ] as $name => [$label, $options])
        <label class="block">{{ $label }}
            <select name="{{ $name }}" class="{{ $input }}">
                <option value="">-- Επιλέξτε --</option>
                @foreach ($options as $option)
                    <option value="{{ $option }}" @selected(old($name, $project?->$name) == $option)>{{ $option }}</option>
                @endforeach
            </select>
        </label>
    @endforeach
</div>

<label class="block">Thumbnail (έως 4 MB)
    <input type="file" name="thumbnail" accept="image/*" @required(!$project) class="{{ $file }}">
</label>
@if ($project?->thumbnail)
    <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="Thumbnail" class="max-h-32 rounded-lg">
@endif

<label class="block">Screenshots (πολλαπλές εικόνες, έως 4 MB η καθεμία)
    <input type="file" name="screenshots[]" accept="image/*" multiple class="{{ $file }}">
</label>
@if ($project?->screenshots)
    <div class="flex flex-wrap gap-3">
        @foreach ($project->screenshots as $screenshot)
            <label class="text-sm">
                <img src="{{ asset('storage/' . $screenshot) }}" alt="Screenshot" class="h-24 rounded-lg">
                <input type="checkbox" name="remove_screenshots[]" value="{{ $screenshot }}"> Διαγραφή
            </label>
        @endforeach
    </div>
@endif

<label class="block">Αρχεία εργασίας (zip, rar, 7z, apk, pdf, doc, docx, ppt, pptx, mp4 — έως 500 MB το καθένα)
    <input type="file" name="files[]" multiple accept=".zip,.rar,.7z,.apk,.pdf,.doc,.docx,.ppt,.pptx,.mp4" class="{{ $file }}">
</label>
@if ($project?->files->isNotEmpty())
    <ul class="space-y-1 text-sm">
        @foreach ($project->files as $f)
            <li class="flex flex-wrap justify-between gap-2 rounded-lg bg-slate-800 px-3 py-2">
                <span class="break-all">{{ $f->original_name }} ({{ $f->readable_size }})</span>
                <label><input type="checkbox" name="remove_files[]" value="{{ $f->id }}"> Διαγραφή</label>
            </li>
        @endforeach
    </ul>
@endif

<fieldset>
    <legend>Σύνδεσμοι (π.χ. GitHub, Live Site)</legend>
    <div id="links" class="space-y-2 mt-1">
        @foreach ($links as $link)
            <div class="link-row flex gap-2">
                <input type="url" name="links[]" value="{{ $link }}" placeholder="https://github.com/username/project" class="{{ $input }}">
                <button type="button" class="remove-link mt-1 rounded-lg bg-red-600 px-3" aria-label="Αφαίρεση συνδέσμου">−</button>
            </div>
        @endforeach
    </div>
    <button type="button" id="add-link" class="mt-2 rounded-lg bg-slate-700 hover:bg-slate-600 px-4 py-2 text-sm">+ Προσθήκη Συνδέσμου</button>
</fieldset>

<script>
    (() => {
        const list = document.getElementById('links');
        const template = list.firstElementChild.cloneNode(true);
        template.querySelector('input').setAttribute('value', '');

        document.getElementById('add-link').addEventListener('click', () => list.appendChild(template.cloneNode(true)));
        list.addEventListener('click', e => {
            if (e.target.classList.contains('remove-link')) e.target.closest('.link-row').remove();
        });
    })();
</script>
