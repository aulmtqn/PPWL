<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function projects(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $technologies = Technology::orderBy('name')->get();

        $allowedSorts = [
            '', 'terbaru', 'terlama', 'az', 'judul',
            'project_date', 'tanggal_terbaru', 'tanggal_terlama',
        ];
        $sort = (string) $request->query('sort', '');
        $filterError = null;

        if (! in_array($sort, $allowedSorts, true)) {
            $filterError = 'Parameter pengurutan tidak dikenali. Menampilkan urutan terbaru.';
        } elseif ($request->filled('category') && ! $categories->contains('slug', $request->query('category'))) {
            $filterError = 'Kategori yang dipilih tidak ditemukan. Silakan reset atau pilih kategori lain.';
        } elseif ($request->filled('technology') && ! $technologies->contains('slug', $request->query('technology'))) {
            $filterError = 'Teknologi yang dipilih tidak ditemukan. Silakan reset atau pilih teknologi lain.';
        }

        $query = Project::with(['category', 'technologies'])
            ->where('status', 'published')
            ->when($request->search, fn ($q, $s) =>
                // Kelompokkan orWhere di dalam closure agar filter status published tidak bocor
                $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) =>
                $q->whereHas('category', fn ($w) => $w->where('slug', $c)))
            ->when($request->technology, fn ($q, $t) =>
                $q->whereHas('technologies', fn ($w) => $w->where('slug', $t)));

        switch ($sort) {
            case 'terlama':
                $query->oldest();
                break;
            case 'az':
            case 'judul':
                $query->orderBy('title');
                break;
            case 'project_date':
            case 'tanggal_terbaru':
                $query->orderByDesc('project_date')->latest('id');
                break;
            case 'tanggal_terlama':
                $query->orderBy('project_date')->oldest('id');
                break;
            default:
                $query->latest();
        }

        $projects = $query->paginate(9)->withQueryString();

        return view('projects', compact('projects', 'categories', 'technologies', 'filterError'));
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        $project->load(['category', 'technologies', 'images']);

        return view('portofolio.project', compact('project'));
    }
}
