<div class="flex flex-wrap gap-2">
    @foreach (array_filter([$project->education_level, $project->class_level, $project->year, $project->project_type]) as $tag)
        <span class="rounded-full border border-purple-500/40 bg-purple-500/10 px-3 py-1 text-xs text-purple-200">{{ $tag }}</span>
    @endforeach
</div>
