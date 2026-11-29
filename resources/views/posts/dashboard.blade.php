@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto py-5 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Dashboard Admin</h1>
            <p class="text-sm text-gray-700 mt-1">Ringkasan inventaris portofolio dan pesan masuk dari pengunjung.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('post.contacts.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                Buka Messages
            </a>
            <a href="{{ route('post.projects.create') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                Tambah Project Baru
            </a>
        </div>
    </div>

    <section aria-label="Ringkasan utama">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <x-stat-card label="Projects" :value="$totalProjects" color="text-gray-900" :href="route('post.projects.index')" />
            <x-stat-card label="Categories" :value="$totalCategories" color="text-gray-900" />
            <x-stat-card label="Technologies" :value="$totalTechnologies" color="text-gray-900" />
            <x-stat-card label="Skills" :value="$totalSkills" color="text-gray-900" :href="route('post.skills.index')" />
            <x-stat-card label="Messages" :value="$totalMessages" color="text-blue-700" :href="route('post.contacts.index')" />
            <x-stat-card label="Messages Belum Dibaca" :value="$unreadMessages" color="text-amber-800" :href="route('post.contacts.index', ['status' => 'unread'])" />
        </div>
    </section>

    <section aria-label="Status publikasi dan keahlian">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <x-stat-card label="Project Published" :value="$totalPublished" color="text-emerald-700" :href="route('post.projects.index', ['status' => 'published'])" />
            <x-stat-card label="Project Draft" :value="$totalDraft" color="text-gray-700" :href="route('post.projects.index', ['status' => 'draft'])" />
            <x-stat-card label="Skill Teratas"
                         :value="$topSkill ? $topSkill->name . ' (' . $topSkill->percentage . '%)' : 'Belum diisi'"
                         color="text-blue-700"
                         :href="route('post.skills.index')" />
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="bg-white rounded-lg border border-gray-300 shadow-sm p-5 sm:p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Project per Kategori</h2>
            <ul class="divide-y divide-gray-200">
                @forelse ($categories as $category)
                    <li class="py-2.5 flex items-center justify-between gap-4">
                        <span class="text-sm font-medium text-gray-900">{{ $category->name }}</span>
                        <span class="text-sm font-bold text-gray-900">{{ $category->projects_count }} project</span>
                    </li>
                @empty
                    <li class="py-4 text-sm text-gray-700">
                        Belum ada kategori terdaftar di basis data. Jalankan seeder kategori terlebih dahulu.
                    </li>
                @endforelse
            </ul>
        </section>

        <section class="bg-white rounded-lg border border-gray-300 shadow-sm p-5 sm:p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">5 Project Terbaru</h2>
            <ul class="divide-y divide-gray-200">
                @forelse ($latestProjects as $project)
                    <li class="py-1.5 flex items-center justify-between gap-4">
                        <a href="{{ route('post.projects.edit', $project) }}"
                           class="inline-flex items-center min-h-[44px] text-sm font-semibold text-blue-700 hover:text-blue-800 active:text-blue-900 underline underline-offset-2">
                            {{ $project->title }}
                        </a>
                        <span class="text-xs font-medium text-gray-700 whitespace-nowrap">
                            {{ $project->category->name ?? 'Tanpa Kategori' }}
                        </span>
                    </li>
                @empty
                    <li class="py-4 text-sm text-gray-700 space-y-2">
                        <p>Belum ada project tersimpan.</p>
                        <a href="{{ route('post.projects.create') }}"
                           class="inline-flex items-center min-h-[44px] text-sm font-semibold text-blue-700 underline underline-offset-2">
                            Buat project pertama
                        </a>
                    </li>
                @endforelse
            </ul>
        </section>
    </div>
</div>
@endsection
