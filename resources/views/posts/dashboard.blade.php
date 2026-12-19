@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="max-w-7xl mx-auto py-5 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Dashboard Admin</h1>
            <p class="text-sm text-gray-700 mt-1">Ringkasan inventaris portofolio, status cache, antrean queue, dan pesan masuk.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('post.categories.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                Kelola Kategori
            </a>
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

    @if (session('success'))
        <div role="status" class="p-4 bg-emerald-50 text-emerald-900 border border-emerald-700 rounded-md text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <section aria-label="Ringkasan utama">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <x-stat-card label="Projects" :value="$totalProjects" color="text-gray-900" :href="route('post.projects.index')" />
            <x-stat-card label="Categories" :value="$totalCategories" color="text-gray-900" :href="route('post.categories.index')" />
            <x-stat-card label="Technologies" :value="$totalTechnologies" color="text-gray-900" />
            <x-stat-card label="Skills" :value="$totalSkills" color="text-gray-900" :href="route('post.skills.index')" />
            <x-stat-card label="Experiences" :value="$totalExperiences" color="text-gray-900" :href="route('post.experiences.index')" />
            <x-stat-card label="Educations" :value="$totalEducations" color="text-gray-900" :href="route('post.educations.index')" />
            <x-stat-card label="Messages" :value="$totalMessages" color="text-blue-700" :href="route('post.contacts.index')" />
            <x-stat-card label="Messages Belum Dibaca" :value="$unreadMessages" color="text-amber-800" :href="route('post.contacts.index', ['status' => 'unread'])" />
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section aria-labelledby="cache-widget-heading" class="bg-white rounded-lg border border-gray-300 shadow-sm p-5 sm:p-6 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 id="cache-widget-heading" class="text-lg font-bold text-gray-900">Status Cache Portofolio</h2>
                    <p class="text-xs text-gray-700 mt-0.5">Memantau status key pada driver cache database (<code class="font-mono text-gray-900">Cache::has</code>).</p>
                </div>
                <form method="POST" action="{{ route('post.cache.clear') }}">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                        Bersihkan Semua Cache
                    </button>
                </form>
            </div>

            <ul class="divide-y divide-gray-200">
                @foreach ($cacheStatuses as $item)
                    <li class="py-2.5 flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-900 break-all">{{ $item['key'] }}</p>
                            <p class="text-xs text-gray-700">{{ $item['label'] }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            @if ($item['active'])
                                <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold bg-emerald-100 text-emerald-900 border border-emerald-700">
                                    Aktif (HIT)
                                </span>
                                <form method="POST" action="{{ route('post.cache.clear') }}">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $item['key'] }}">
                                    <button type="submit"
                                            class="inline-flex items-center justify-center min-h-[44px] px-3 py-1.5 rounded border border-gray-500 bg-white text-xs font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold bg-gray-200 text-gray-800 border border-gray-400">
                                    Kosong (MISS)
                                </span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <section aria-labelledby="queue-widget-heading" class="bg-white rounded-lg border border-gray-300 shadow-sm p-5 sm:p-6 flex flex-col justify-between gap-4">
            <div class="space-y-4">
                <div>
                    <h2 id="queue-widget-heading" class="text-lg font-bold text-gray-900">Status Antrean Queue</h2>
                    <p class="text-xs text-gray-700 mt-0.5">Jumlah job dari tabel <code class="font-mono text-gray-900">jobs</code> (pending) dan <code class="font-mono text-gray-900">failed_jobs</code> (gagal).</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-md border border-gray-300 p-4 space-y-1">
                        <p class="text-xs font-semibold text-gray-700">Job Pending</p>
                        <p class="text-3xl font-bold tabular-nums {{ $pendingJobs > 0 ? 'text-amber-800' : 'text-gray-900' }}">
                            {{ $pendingJobs }}
                        </p>
                        <p class="text-xs text-gray-700">
                            {{ $pendingJobs > 0 ? 'Menunggu diproses oleh queue worker.' : 'Tidak ada antrean tertunda.' }}
                        </p>
                    </div>

                    <div class="rounded-md border border-gray-300 p-4 space-y-1">
                        <p class="text-xs font-semibold text-gray-700">Job Failed</p>
                        <p class="text-3xl font-bold tabular-nums {{ $failedJobs > 0 ? 'text-red-700' : 'text-gray-900' }}">
                            {{ $failedJobs }}
                        </p>
                        <p class="text-xs text-gray-700">
                            {{ $failedJobs > 0 ? 'Periksa php artisan queue:failed lalu retry.' : 'Tidak ada job yang gagal.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="rounded-md bg-gray-50 border border-gray-300 p-3.5 text-xs text-gray-800 space-y-1">
                <p class="font-semibold text-gray-900">Perintah Worker Lokal:</p>
                <p>Jalankan worker: <code class="font-mono text-gray-900">php artisan queue:work</code></p>
                <p>Cek & ulang job gagal: <code class="font-mono text-gray-900">php artisan queue:failed</code> / <code class="font-mono text-gray-900">php artisan queue:retry all</code></p>
            </div>
        </section>
    </div>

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
            <div class="flex items-center justify-between gap-2 mb-4">
                <h2 class="text-lg font-bold text-gray-900">Project per Kategori</h2>
                <a href="{{ route('post.categories.index') }}"
                   class="inline-flex items-center min-h-[44px] text-sm font-semibold text-blue-700 hover:text-blue-800 underline underline-offset-2">
                    Kelola
                </a>
            </div>
            <ul class="divide-y divide-gray-200">
                @forelse ($categories as $category)
                    <li class="py-2.5 flex items-center justify-between gap-4">
                        <span class="text-sm font-medium text-gray-900">{{ $category->name }}</span>
                        <span class="text-sm font-bold text-gray-900">{{ $category->projects_count }} project</span>
                    </li>
                @empty
                    <li class="py-4 text-sm text-gray-700">
                        Belum ada kategori terdaftar di basis data. Tambahkan lewat menu Kelola Kategori.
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
