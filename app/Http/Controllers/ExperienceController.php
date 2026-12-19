<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExperienceController extends Controller
{
    public function index()
    {
        return view('posts.experiences.index', [
            'experiences' => Experience::orderBy('sort_order')->latest('id')->get(),
        ]);
    }

    public function create()
    {
        return view('posts.experiences.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        Experience::create($validated);

        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')
            ->with('success', 'Pengalaman berhasil ditambahkan.');
    }

    public function edit(Experience $experience)
    {
        return view('posts.experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        $validated = $request->validate($this->rules());
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $experience->update($validated);

        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')
            ->with('success', 'Pengalaman berhasil diperbarui.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();

        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')
            ->with('success', 'Pengalaman dihapus.');
    }

    private function rules(): array
    {
        return [
            'title'        => 'required|string|max:150',
            'organization' => 'required|string|max:150',
            'period'       => 'required|string|max:100',
            'description'  => 'nullable|string',
            'sort_order'   => 'nullable|integer|min:0|max:999',
        ];
    }
}
