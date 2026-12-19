@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:py-10 px-4 sm:px-6 lg:px-8 space-y-10">
    <section aria-labelledby="home-heading" class="bg-white rounded-lg border border-gray-300 shadow-sm p-6 sm:p-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-end">
            <div class="lg:col-span-8 space-y-3">
                <h1 id="home-heading" class="text-2xl sm:text-4xl font-bold text-gray-900 tracking-tight">
                    Portofolio Aulia Muttaqin Lubis
                </h1>
                <p class="text-base text-gray-700 max-w-2xl leading-relaxed">
                    Mahasiswa Program Studi Teknologi Rekayasa Perangkat Lunak Universitas Gadjah Mada. Halaman ini menampilkan proyek unggulan dan daftar keahlian yang dimuat melalui cache Laravel.
                </p>
            </div>
            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-3">
                <a href="{{ route('projects') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                    Lihat Semua Project
                </a>
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                    Kirim Pesan
                </a>
            </div>
        </div>
    </section>

    <section aria-labelledby="featured-heading" class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <h2 id="featured-heading" class="text-xl sm:text-2xl font-bold text-gray-900">Project Unggulan</h2>
                <p class="text-sm text-gray-700 mt-1">Maksimal 6 proyek berstatus published yang ditandai unggulan.</p>
            </div>
            <a href="{{ route('projects') }}"
               class="inline-flex items-center min-h-[44px] text-sm font-semibold text-blue-700 hover:text-blue-800 active:text-blue-900 underline underline-offset-2">
                Jelajahi katalog lengkap
            </a>
        </div>

        @if ($featured->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($featured as $project)
                    <a href="{{ route('projects.show', $project) }}"
                       class="group bg-white rounded-lg border border-gray-300 shadow-sm hover:border-blue-700 transition overflow-hidden flex flex-col">
                        @if ($project->thumbnail)
                            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                 alt="{{ $project->title }}"
                                 width="640"
                                 height="400"
                                 @if ($loop->first) fetchpriority="high" @endif
                                 class="w-full aspect-[16/10] object-cover">
                        @else
                            <div class="w-full aspect-[16/10] bg-gray-200 flex items-center justify-center px-4 text-center text-sm font-medium text-gray-700">
                                Belum ada thumbnail
                            </div>
                        @endif

                        <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                            <div>
                                <p class="text-xs font-semibold text-gray-700">
                                    {{ $project->category->name ?? 'Tanpa Kategori' }}
                                </p>
                                <h3 class="text-lg font-bold text-gray-900 group-hover:text-blue-700 mt-1">
                                    {{ $project->title }}
                                </h3>
                                <p class="text-sm text-gray-700 mt-2 leading-relaxed">
                                    {{ $project->short_description ?: Str::limit($project->description, 100) }}
                                </p>
                            </div>
                            <span class="text-sm font-semibold text-blue-700 underline underline-offset-2">
                                Baca detail project
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-lg border border-gray-300 p-6 text-sm text-gray-700 space-y-2">
                <p class="font-semibold text-gray-900">Belum ada project unggulan yang dipublikasikan.</p>
                <p>Tandai minimal satu project berstatus Published sebagai unggulan di panel admin agar tampil di sini.</p>
                <a href="{{ route('projects') }}"
                   class="inline-flex items-center min-h-[44px] font-semibold text-blue-700 hover:text-blue-800 underline underline-offset-2">
                    Lihat daftar project publik lainnya
                </a>
            </div>
        @endif
    </section>

    <section aria-labelledby="skills-heading" class="bg-white rounded-lg border border-gray-300 shadow-sm p-6 sm:p-8 space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
            <div>
                <h2 id="skills-heading" class="text-xl sm:text-2xl font-bold text-gray-900">Keahlian Utama</h2>
                <p class="text-sm text-gray-700 mt-1">Ringkasan kemampuan teknis dan tingkat penguasaannya.</p>
            </div>
            <a href="{{ route('about') }}"
               class="inline-flex items-center min-h-[44px] text-sm font-semibold text-blue-700 hover:text-blue-800 active:text-blue-900 underline underline-offset-2">
                Lihat riwayat pengalaman & pendidikan
            </a>
        </div>

        @if ($skills->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($skills as $skill)
                    <div class="rounded-md border border-gray-300 p-4 space-y-2">
                        <div class="flex items-baseline justify-between gap-3">
                            <h3 class="text-base font-bold text-gray-900">{{ $skill->name }}</h3>
                            <span class="text-sm font-bold text-blue-700 tabular-nums">{{ $skill->percentage }}%</span>
                        </div>
                        <p class="text-xs font-medium text-gray-700">Level: {{ $skill->level ?? 'Belum diatur' }}</p>
                        <div class="w-full h-2.5 bg-gray-200 rounded overflow-hidden" role="progressbar"
                             aria-label="Penguasaan {{ $skill->name }}"
                             aria-valuenow="{{ $skill->percentage }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="h-full bg-blue-700 rounded" style="width: {{ min(100, max(0, (int) $skill->percentage)) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-md border border-gray-300 p-4 text-sm text-gray-700">
                Belum ada data skill yang tersimpan di basis data.
            </div>
        @endif
    </section>
</div>
@endsection
