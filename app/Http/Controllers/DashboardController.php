<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;

class DashboardController extends Controller
{
    public function index()
    {
        return view('posts.dashboard', [
            'totalProjects'     => Project::count(),
            'totalCategories'   => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills'       => Skill::count(),
            'totalMessages'     => Contact::count(),
            'unreadMessages'    => Contact::where('is_read', false)->count(),
            'totalPublished'    => Project::where('status', 'published')->count(),
            'totalDraft'        => Project::where('status', 'draft')->count(),
            'topSkill'          => Skill::orderByDesc('percentage')->first(),
            'categories'        => Category::withCount('projects')->orderBy('name')->get(),
            'latestProjects'    => Project::with('category')->latest()->take(5)->get(),
        ]);
    }
}
