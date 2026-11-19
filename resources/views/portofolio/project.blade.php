@extends('layouts.app')

@section('title', $project->title)

@section('content')
<div class="max-w-5xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-6">
    <div>
        <a href="{{ route('projects') }}"
           class="inline-flex items-center min-h-[44px] px-3 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
            Kembali ke Katalog Project
        </a>
    </div>

    <article class="bg-white border border-gray-300 rounded-lg p-5 sm:p-7 space-y-6">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-3 text-xs font-semibold text-gray-700">
                <span class="px-2.5 py-1 rounded bg-gray-100 border border-gray-400 text-gray-800">
                    {{ $project->category->name ?? 'Tanpa Kategori' }}
                </span>
                @if ($project->project_date)
                    <time datetime="{{ $project->project_date }}">
                        Tanggal Project: {{ \Illuminate\Support\Carbon::parse($project->project_date)->format('d M Y') }}
                    </time>
                @endif
            </div>

            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $project->title }}</h1>

            @if ($project->short_description)
                <p class="text-base text-gray-700">{{ $project->short_description }}</p>
            @endif
        </div>

        @if ($project->technologies->isNotEmpty())
            <ul aria-label="Teknologi yang digunakan" class="flex flex-wrap gap-2">
                @foreach ($project->technologies as $tech)
                    <li class="text-xs font-semibold bg-gray-100 text-gray-800 border border-gray-400 px-3 py-1 rounded">
                        {{ $tech->name }}
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($project->thumbnail)
            <img src="{{ asset('storage/' . $project->thumbnail) }}"
                 alt="Gambar utama {{ $project->title }}"
                 width="960" height="540"
                 fetchpriority="high"
                 class="w-full max-h-[28rem] object-cover rounded-lg border border-gray-300 bg-gray-200">
        @endif

        @if ($project->description)
            <div class="prose max-w-none text-gray-800 whitespace-pre-line leading-relaxed">{{ $project->description }}</div>
        @endif

        @if ($project->project_url || $project->repository_url)
            <div class="flex flex-wrap gap-3 pt-4 border-t border-gray-200">
                @if ($project->project_url)
                    <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                        Buka Demo Project
                    </a>
                @endif
                @if ($project->repository_url)
                    <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                        Lihat Kode Repository
                    </a>
                @endif
            </div>
        @endif
    </article>

    @if ($project->images->isNotEmpty())
        <section aria-labelledby="gallery-heading" class="space-y-4">
            <h2 id="gallery-heading" class="text-xl sm:text-2xl font-bold text-gray-900">Galeri Dokumentasi</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($project->images as $img)
                    <figure class="bg-white rounded-lg border border-gray-300 overflow-hidden">
                        <img src="{{ asset('storage/' . $img->image) }}"
                             alt="{{ $img->caption ?: 'Dokumentasi ' . $project->title }}"
                             width="640" height="384"
                             loading="lazy"
                             class="w-full h-48 object-cover bg-gray-200">
                        @if ($img->caption)
                            <figcaption class="p-3 text-sm text-gray-800">{{ $img->caption }}</figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
