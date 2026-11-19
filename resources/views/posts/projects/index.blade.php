@extends('layouts.app')

@section('title', 'Kelola Project')

@section('content')
@php
    $hasAdminFilter = filled($search) || filled($status) || ((int) $perPage !== 10);
@endphp

<div class="max-w-7xl mx-auto py-5 sm:py-8 px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Kelola Project</h1>
            <p class="text-sm text-gray-700 mt-1">Cari, filter status publikasi, atau perbarui daftar project portofolio.</p>
        </div>
        <a href="{{ route('post.projects.create') }}"
           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition self-start sm:self-auto">
            Tambah Project Baru
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="mb-4 p-3.5 bg-emerald-100 text-emerald-900 border border-emerald-700 rounded-lg text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    @if (! empty($filterError))
        <div role="alert" class="mb-4 p-3.5 bg-red-50 text-red-900 border border-red-600 rounded-lg text-sm flex flex-wrap items-center justify-between gap-3">
            <span>{{ $filterError }}</span>
            <a href="{{ route('post.projects.index') }}"
               class="inline-flex items-center min-h-[44px] px-3 py-2 rounded-md border border-red-700 bg-white font-semibold text-red-900 hover:bg-red-100 active:bg-red-200 transition">
                Reset filter
            </a>
        </div>
    @endif

    <form id="admin-filter-form" method="GET" action="{{ route('post.projects.index') }}"
          class="bg-white p-4 rounded-lg border border-gray-300 shadow-sm mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
            <div>
                <label for="admin-search" class="block text-sm font-semibold text-gray-800 mb-1">Cari Project</label>
                <input type="text" id="admin-search" name="search" value="{{ $search }}"
                       placeholder="Judul atau ringkasan..."
                       class="w-full min-h-[44px] border border-gray-500 rounded-md px-3 py-2 text-gray-900 placeholder-gray-600 focus:border-blue-700 focus:ring-blue-700">
            </div>

            <div>
                <label for="admin-status" class="block text-sm font-semibold text-gray-800 mb-1">Status</label>
                <select id="admin-status" name="status"
                        class="w-full min-h-[44px] border border-gray-500 rounded-md px-3 py-2 text-gray-900 bg-white focus:border-blue-700 focus:ring-blue-700">
                    <option value="">Semua status</option>
                    <option value="published" @selected($status === 'published')>Published</option>
                    <option value="draft" @selected($status === 'draft')>Draft</option>
                </select>
            </div>

            <div>
                <label for="admin-per-page" class="block text-sm font-semibold text-gray-800 mb-1">Baris per Halaman</label>
                <select id="admin-per-page" name="per_page"
                        class="w-full min-h-[44px] border border-gray-500 rounded-md px-3 py-2 text-gray-900 bg-white focus:border-blue-700 focus:ring-blue-700">
                    @foreach ([5, 10, 25] as $jumlah)
                        <option value="{{ $jumlah }}" @selected($perPage == $jumlah)>{{ $jumlah }} baris</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="submit" id="admin-filter-submit"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 disabled:bg-gray-500 transition">
                    Terapkan
                </button>

                @if ($hasAdminFilter)
                    <a href="{{ route('post.projects.index') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </div>

        <p id="admin-filter-status" role="status" aria-live="polite" class="mt-3 pt-3 border-t border-gray-200 text-sm text-gray-800">
            <span class="font-bold text-gray-900">{{ $projects->total() }}</span> hasil ditemukan
            @if ($hasAdminFilter)
                <span class="text-gray-700">(filter aktif)</span>
            @endif
        </p>
    </form>

    {{-- Tampilan kartu bertumpuk khusus layar sempit agar tidak terjadi scroll horizontal --}}
    <div class="md:hidden space-y-3">
        @forelse ($projects as $project)
            <article class="bg-white border border-gray-300 rounded-lg p-4 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold text-gray-700">#{{ $projects->firstItem() + $loop->index }} - {{ $project->category->name ?? 'Tanpa Kategori' }}</span>
                        <h2 class="text-base font-bold text-gray-900 mt-0.5">{{ $project->title }}</h2>
                    </div>
                    <span class="px-2.5 py-1 rounded text-xs font-semibold border
                        {{ $project->status === 'published' ? 'bg-emerald-100 text-emerald-900 border-emerald-700' : 'bg-gray-200 text-gray-800 border-gray-500' }}">
                        {{ ucfirst($project->status) }}
                    </span>
                </div>

                <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-700">
                    <span>Galeri: {{ $project->images_count }} gambar</span>
                    <span>Dibuat: {{ $project->created_at->format('d M Y') }}</span>
                </div>

                <div class="pt-2 border-t border-gray-200">
                    <a href="{{ route('post.projects.edit', $project) }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                        Edit Project
                    </a>
                </div>
            </article>
        @empty
            <div class="bg-white border border-gray-300 rounded-lg p-6 text-center">
                <p class="text-sm font-semibold text-gray-900">
                    {{ $hasAdminFilter ? 'Tidak ada project yang sesuai dengan filter.' : 'Belum ada data project.' }}
                </p>
                @if ($hasAdminFilter)
                    <a href="{{ route('post.projects.index') }}"
                       class="mt-3 inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 transition">
                        Reset Filter
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    {{-- Tabel penuh untuk layar tablet ke atas --}}
    <div class="hidden md:block overflow-x-auto bg-white rounded-lg border border-gray-300 shadow-sm">
        <table class="min-w-full border-collapse">
            <thead class="bg-gray-900 text-white text-sm">
                <tr>
                    <th scope="col" class="py-3 px-4 text-left font-semibold">No</th>
                    <th scope="col" class="py-3 px-4 text-left font-semibold">Thumbnail</th>
                    <th scope="col" class="py-3 px-4 text-left font-semibold">Judul Project</th>
                    <th scope="col" class="py-3 px-4 text-left font-semibold">Kategori</th>
                    <th scope="col" class="py-3 px-4 text-left font-semibold">Status</th>
                    <th scope="col" class="py-3 px-4 text-left font-semibold">Gallery</th>
                    <th scope="col" class="py-3 px-4 text-left font-semibold">Tanggal Project</th>
                    <th scope="col" class="py-3 px-4 text-left font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-800 text-sm divide-y divide-gray-200">
                @forelse ($projects as $project)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $projects->firstItem() + $loop->index }}</td>
                        <td class="py-3 px-4">
                            @if ($project->thumbnail)
                                <img src="{{ asset('storage/' . $project->thumbnail) }}"
                                     alt="Thumbnail {{ $project->title }}"
                                     width="80" height="56"
                                     loading="lazy"
                                     class="w-20 h-14 object-cover rounded border border-gray-300 bg-gray-200">
                            @else
                                <span class="text-gray-700 text-xs">Tanpa gambar</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 font-semibold text-gray-900">{{ $project->title }}</td>
                        <td class="py-3 px-4">{{ $project->category->name ?? 'Tanpa Kategori' }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-block px-2.5 py-1 rounded text-xs font-semibold border
                                {{ $project->status === 'published' ? 'bg-emerald-100 text-emerald-900 border-emerald-700' : 'bg-gray-200 text-gray-800 border-gray-500' }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        </td>
                        <td class="py-3 px-4">{{ $project->images_count }} gambar</td>
                        <td class="py-3 px-4">
                            {{ $project->project_date ? \Illuminate\Support\Carbon::parse($project->project_date)->format('d M Y') : $project->created_at->format('d M Y') }}
                        </td>
                        <td class="py-3 px-4">
                            <a href="{{ route('post.projects.edit', $project) }}"
                               class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 rounded-md bg-blue-700 text-xs font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-8 px-4 text-center text-gray-800">
                            <p class="font-semibold">
                                {{ $hasAdminFilter ? 'Tidak ada project yang sesuai dengan pencarian atau filter status.' : 'Belum ada data project.' }}
                            </p>
                            @if ($hasAdminFilter)
                                <div class="mt-3">
                                    <a href="{{ route('post.projects.index') }}"
                                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 transition">
                                        Reset Filter
                                    </a>
                                </div>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 flex flex-wrap gap-x-5 gap-y-1 text-sm text-gray-800">
        <span>Halaman: <strong>{{ $projects->currentPage() }}</strong></span>
        <span>Total data: <strong>{{ $projects->total() }}</strong></span>
        <span>Data per halaman: <strong>{{ $projects->perPage() }}</strong></span>
    </div>

    <div class="mt-4">
        {{ $projects->links() }}
    </div>
</div>

<script>
    document.getElementById('admin-filter-form')?.addEventListener('submit', function () {
        const btn = document.getElementById('admin-filter-submit');
        const status = document.getElementById('admin-filter-status');
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Memuat...';
        }
        if (status) {
            status.textContent = 'Memuat daftar project...';
        }
    });
</script>
@endsection
