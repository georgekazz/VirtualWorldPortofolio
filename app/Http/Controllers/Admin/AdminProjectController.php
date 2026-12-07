<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminProjectController extends Controller
{
    public const EDUCATION_LEVELS = ['Δημοτικό', 'Γυμνάσιο', 'Λύκειο', 'Ανώτατη Εκπαίδευση'];
    public const CLASS_LEVELS = ["Α'", "Β'", "Γ'", "Δ'", "Ε'", "ΣΤ'"];
    public const PROJECT_TYPES = ['Πτυχιακή', 'Διπλωματική', 'Διδακτορικό', 'Άλλο'];

    // Μέγιστο μέγεθος ανά αρχείο σε KB (500 MB)
    private const MAX_FILE_KB = 512000;

    public function index()
    {
        $projects = Project::withCount('files')->latest()->paginate(10);

        return view('admin.dashboard', compact('projects'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);

        $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        $data['screenshots'] = $this->storeScreenshots($request);

        $project = Project::create($data);
        $this->storeFiles($request, $project);

        return redirect()->route('admin.dashboard')->with('success', 'Το project αποθηκεύτηκε.');
    }

    public function edit(Project $project)
    {
        $project->load('files');

        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validated($request, false);

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        } else {
            unset($data['thumbnail']);
        }

        // Διαγράφονται μόνο screenshots που ανήκουν σε αυτό το project
        $remove = array_intersect($request->input('remove_screenshots', []), $project->screenshots);
        Storage::disk('public')->delete($remove);
        $data['screenshots'] = array_merge(
            array_diff($project->screenshots, $remove),
            $this->storeScreenshots($request)
        );

        $project->update($data);

        foreach ($project->files()->whereIn('id', $request->input('remove_files', []))->get() as $file) {
            Storage::disk('local')->delete($file->path);
            $file->delete();
        }
        $this->storeFiles($request, $project);

        return redirect()->route('admin.dashboard')->with('success', 'Οι αλλαγές αποθηκεύτηκαν.');
    }

    public function destroy(Project $project)
    {
        Storage::disk('public')->delete(array_filter([$project->thumbnail, ...$project->screenshots]));
        Storage::disk('local')->delete($project->files()->pluck('path')->all());
        $project->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Το project διαγράφηκε.');
    }

    private function validated(Request $request, bool $creating): array
    {
        // Αφαίρεση κενών πεδίων συνδέσμων πριν τον έλεγχο
        $request->merge(['links' => array_values(array_filter((array) $request->input('links', [])))]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author_first_name' => ['required', 'string', 'max:255'],
            'author_last_name' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string', 'max:500'],
            'full_description' => ['required', 'string'],
            'thumbnail' => [$creating ? 'required' : 'nullable', 'image', 'max:4096'],
            'screenshots.*' => ['image', 'max:4096'],
            'links' => ['array'],
            'links.*' => ['url:http,https', 'max:2000'],
            'files.*' => ['file', 'extensions:zip,rar,7z,apk,pdf,doc,docx,ppt,pptx,mp4', 'max:' . self::MAX_FILE_KB],
            'education_level' => ['nullable', Rule::in(self::EDUCATION_LEVELS)],
            'class_level' => ['nullable', Rule::in(self::CLASS_LEVELS)],
            'year' => ['nullable', 'integer', 'between:2012,' . date('Y')],
            'project_type' => ['nullable', Rule::in(self::PROJECT_TYPES)],
        ]);

        unset($data['files'], $data['screenshots']);
        $data['links'] = $request->input('links');

        return $data;
    }

    private function storeScreenshots(Request $request): array
    {
        return array_map(
            fn ($image) => $image->store('screenshots', 'public'),
            $request->file('screenshots', [])
        );
    }

    private function storeFiles(Request $request, Project $project): void
    {
        foreach ($request->file('files', []) as $upload) {
            // Τυχαίο όνομα στον δίσκο, το αρχικό όνομα κρατιέται για τη λήψη
            $name = $upload->hashName();
            $name = pathinfo($name, PATHINFO_FILENAME) . '.' . strtolower($upload->getClientOriginalExtension());

            $project->files()->create([
                'original_name' => $upload->getClientOriginalName(),
                'path' => $upload->storeAs('project-files/' . $project->id, $name, 'local'),
                'size' => $upload->getSize(),
            ]);
        }
    }
}
