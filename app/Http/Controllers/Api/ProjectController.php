<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        // Group OR search clauses inside nested where() so draft records never leak out.
        $projects = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            ->when($request->search, fn ($query, $search) =>
                $query->where(fn ($w) => $w->where('title', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")))
            ->when($request->category, fn ($query, $categorySlug) =>
                $query->whereHas('category', fn ($w) => $w->where('slug', $categorySlug)))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return ProjectResource::collection($projects);
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        return new ProjectResource($project->load(['category', 'technologies']));
    }
}
