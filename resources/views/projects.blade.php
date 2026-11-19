@extends('layouts.app')

@section('title', 'Daftar Project')

@section('content')
@php
    $hasActiveFilter = request()->filled('search')
        || request()->filled('category')
        || request()->filled('technology')
        || request()->filled('sort');
@endphp

<div class="max-w-7xl mx-auto py-5 sm:py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-5 sm:mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Katalog Project</h1>
        <p class="mt-1 text-sm sm:text-base text-gray-700">
            Telusuri dokumentasi project berdasarkan kata kunci, kategori, teknologi, atau tanggal pengerjaan.
        </p>
    </div>

    @if (! empty($filterError) || session('error'))
        <div role="alert" class="mb-5 p-4 bg-red-50 border border-red-600 rounded-lg text-sm text-red-900 flex flex-wrap items-center justify-between gap-3">
            <span>{{ $filterError ?? session('error') }}</span>
            <a href="{{ route('projects') }}" class="inline-flex items-center min-h-[44px] px-3 py-2 rounded-md border border-red-700 font-semibold text-red-900 bg-white hover:bg-red-100 active:bg-red-200 transition">
                Reset parameter
            </a>
        </div>
    @endif

    <form id="public-filter-form" method="GET" action="{{ route('projects') }}"
          class="bg-white p-4 sm:p-5 rounded-lg border border-gray-300 shadow-sm mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label for="search" class="block text-sm font-semibold text-gray-800 mb-1">Kata Kunci</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}"
                       placeholder="Misal: Laravel, Blog..."
                       class="w-full min-h-[44px] border border-gray-500 px-3 py-2 rounded-md text-gray-900 placeholder-gray-600 focus:border-blue-700 focus:ring-blue-700">
            </div>

            <div>
                <label for="category" class="block text-sm font-semibold text-gray-800 mb-1">Kategori</label>
                <select id="category" name="category"
                        class="w-full min-h-[44px] border border-gray-500 px-3 py-2 rounded-md text-gray-900 bg-white focus:border-blue-700 focus:ring-blue-700">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->slug }}" @selected(request('category') === $c->slug)>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="technology" class="block text-sm font-semibold text-gray-800 mb-1">Teknologi</label>
                <select id="technology" name="technology"
                        class="w-full min-h-[44px] border border-gray-500 px-3 py-2 rounded-md text-gray-900 bg-white focus:border-blue-700 focus:ring-blue-700">
                    <option value="">Semua teknologi</option>
                    @foreach ($technologies as $tech)
                        <option value="{{ $tech->slug }}" @selected(request('technology') === $tech->slug)>
                            {{ $tech->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="sort" class="block text-sm font-semibold text-gray-800 mb-1">Urutkan</label>
                <select id="sort" name="sort"
                        class="w-full min-h-[44px] border border-gray-500 px-3 py-2 rounded-md text-gray-900 bg-white focus:border-blue-700 focus:ring-blue-700">
                    <option value="">Terbaru dibuat</option>
                    <option value="terlama" @selected(request('sort') === 'terlama')>Terlama dibuat</option>
                    <option value="az" @selected(in_array(request('sort'), ['az', 'judul'], true))>Judul (A-Z)</option>
                    <option value="project_date" @selected(in_array(request('sort'), ['project_date', 'tanggal_terbaru'], true))>Tanggal project (Terbaru)</option>
                    <option value="tanggal_terlama" @selected(request('sort') === 'tanggal_terlama')>Tanggal project (Terlama)</option>
                </select>
            </div>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-gray-200">
            <p id="filter-status-text" role="status" aria-live="polite" class="text-sm text-gray-800">
                <span class="font-bold text-gray-900">{{ $projects->total() }}</span> hasil ditemukan
                @if ($hasActiveFilter)
                    <span class="text-gray-700">(filter aktif)</span>
                @endif
            </p>

            <div class="flex flex-wrap items-center gap-3">
                @if ($hasActiveFilter)
                    <a href="{{ route('projects') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                        Reset
                    </a>
                @endif

                <button type="submit" id="public-filter-submit"
                        class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 disabled:bg-gray-500 disabled:text-white transition">
                    Terapkan Filter
                </button>
            </div>
        </div>
    </form>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
        @forelse ($projects as $project)
            @php
                $isLeadCard = $projects->onFirstPage() && $loop->first && ! $hasActiveFilter;
            @endphp

            <article class="{{ $isLeadCard ? 'sm:col-span-2 lg:col-span-2' : '' }} bg-white rounded-lg border border-gray-300 hover:border-blue-700 transition overflow-hidden flex flex-col">
                <a href="{{ route('projects.show', $project) }}"
                   class="{{ $isLeadCard ? 'sm:grid sm:grid-cols-2 flex-1' : 'flex flex-col flex-1' }} group hover:bg-gray-50 active:bg-gray-100 transition">
                    @if ($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}"
                             alt="Pratinjau project {{ $project->title }}"
                             width="640" height="384"
                             @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif
                             class="w-full {{ $isLeadCard ? 'h-52 sm:h-full' : 'h-48' }} object-cover bg-gray-200">
                    @else
                        <div class="w-full {{ $isLeadCard ? 'h-52 sm:h-full min-h-[12rem]' : 'h-48' }} bg-gray-200 border-b sm:border-b-0 border-gray-300 flex items-center justify-center px-4 text-sm font-medium text-gray-700">
                            Belum ada gambar pratinjau
                        </div>
                    @endif

                    <div class="p-4 sm:p-5 flex flex-col justify-between flex-1">
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-semibold text-gray-700">
                                <span class="px-2 py-0.5 rounded bg-gray-100 border border-gray-400 text-gray-800">
                                    {{ $project->category->name ?? 'Tanpa Kategori' }}
                                </span>
                                @if ($project->project_date)
                                    <time datetime="{{ $project->project_date }}">
                                        {{ \Illuminate\Support\Carbon::parse($project->project_date)->format('d M Y') }}
                                    </time>
                                @endif
                            </div>

                            <h2 class="{{ $isLeadCard ? 'text-xl sm:text-2xl' : 'text-lg' }} font-bold text-gray-900 group-hover:text-blue-700 mt-2">
                                {{ $project->title }}
                            </h2>

                            <p class="text-sm text-gray-700 mt-2 leading-relaxed">
                                {{ $project->short_description ?: Str::limit($project->description, 100) }}
                            </p>
                        </div>

                        @if ($project->technologies->isNotEmpty())
                            <ul aria-label="Teknologi pada {{ $project->title }}" class="flex flex-wrap gap-1.5 mt-4 pt-3 border-t border-gray-200">
                                @foreach ($project->technologies as $tech)
                                    <li class="text-xs font-medium bg-gray-100 text-gray-800 border border-gray-400 px-2.5 py-1 rounded">
                                        {{ $tech->name }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </a>
            </article>
        @empty
            <div class="col-span-full bg-white border border-gray-300 rounded-lg p-6 sm:p-8 text-center">
                <h2 class="text-lg font-bold text-gray-900">Tidak ada project yang cocok</h2>
                <p class="mt-1 text-sm text-gray-700">
                    @if ($hasActiveFilter)
                        Kombinasi pencarian atau filter saat ini tidak menghasilkan project berstatus published.
                    @else
                        Belum ada project yang dipublikasikan pada katalog saat ini.
                    @endif
                </p>
                @if ($hasActiveFilter)
                    <div class="mt-4">
                        <a href="{{ route('projects') }}"
                           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                            Reset Semua Filter
                        </a>
                    </div>
                @endif
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $projects->links() }}
    </div>
</div>

<script>
    document.getElementById('public-filter-form')?.addEventListener('submit', function () {
        const btn = document.getElementById('public-filter-submit');
        const status = document.getElementById('filter-status-text');
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Memuat...';
        }
        if (status) {
            status.textContent = 'Memuat hasil filter project...';
        }
    });
</script>
@endsection
