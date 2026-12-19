<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const CACHE_KEYS = [
        'portfolio.featured'    => 'Project Unggulan (Home)',
        'portfolio.skills'      => 'Daftar Skills (Home)',
        'portfolio.categories'  => 'Daftar Kategori (Filter Projects)',
        'portfolio.experiences' => 'Pengalaman (About)',
        'portfolio.educations'  => 'Pendidikan (About)',
    ];

    public function index()
    {
        $cacheStatuses = [];
        foreach (self::CACHE_KEYS as $key => $label) {
            $cacheStatuses[] = [
                'key'    => $key,
                'label'  => $label,
                'active' => Cache::has($key),
            ];
        }

        return view('posts.dashboard', [
            'totalProjects'     => Project::count(),
            'totalCategories'   => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills'       => Skill::count(),
            'totalExperiences'  => Experience::count(),
            'totalEducations'   => Education::count(),
            'totalMessages'     => Contact::count(),
            'unreadMessages'    => Contact::where('is_read', false)->count(),
            'totalPublished'    => Project::where('status', 'published')->count(),
            'totalDraft'        => Project::where('status', 'draft')->count(),
            'topSkill'          => Skill::orderByDesc('percentage')->first(),
            'categories'        => Category::withCount('projects')->orderBy('name')->get(),
            'latestProjects'    => Project::with('category')->latest()->take(5)->get(),
            'cacheStatuses'     => $cacheStatuses,
            'pendingJobs'       => DB::table('jobs')->count(),
            'failedJobs'        => DB::table('failed_jobs')->count(),
        ]);
    }

    public function clearCache(Request $request)
    {
        $key = $request->input('key');

        if ($key && array_key_exists($key, self::CACHE_KEYS)) {
            Cache::forget($key);

            return back()->with('success', "Cache {$key} berhasil dibersihkan.");
        }

        foreach (array_keys(self::CACHE_KEYS) as $cacheKey) {
            Cache::forget($cacheKey);
        }

        return back()->with('success', 'Semua cache portofolio berhasil dibersihkan.');
    }
}
