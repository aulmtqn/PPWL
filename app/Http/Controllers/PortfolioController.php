<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
    public function home()
    {
        $featured = Cache::remember('portfolio.featured', 1800, fn () =>
            Project::with('category')
                ->where('status', 'published')
                ->where('is_featured', true)
                ->latest()
                ->take(6)
                ->get()
        );

        $skills = Cache::remember('portfolio.skills', 3600, fn () =>
            Skill::orderBy('name')->get()
        );

        return view('portofolio.home', compact('featured', 'skills'));
    }

    public function about()
    {
        $experiences = Cache::remember('portfolio.experiences', 3600, fn () =>
            Experience::orderBy('sort_order')->latest('id')->get()
        );

        $educations = Cache::remember('portfolio.educations', 3600, fn () =>
            Education::orderBy('sort_order')->latest('id')->get()
        );

        return view('portofolio.about', compact('experiences', 'educations'));
    }

    public function projects(Request $request)
    {
        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get()
        );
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
