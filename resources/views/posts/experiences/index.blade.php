@extends('layouts.app')

@section('title', 'Kelola Pengalaman')

@section('content')
<div class="max-w-5xl mx-auto py-6 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Pengalaman</h1>
            <p class="text-sm text-gray-700 mt-1">Setiap perubahan otomatis membersihkan cache portfolio.experiences.</p>
        </div>
        <a href="{{ route('post.experiences.create') }}"
           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
            Tambah Pengalaman
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="p-4 bg-emerald-50 text-emerald-900 border border-emerald-700 rounded-md text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-lg border border-gray-300 shadow-sm overflow-x-auto">
        <table class="min-w-full border-collapse">
            <thead class="bg-gray-900 text-white">
                <tr>
                    <th class="py-3 px-4 text-left text-sm font-semibold">Peran / Judul</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold">Organisasi</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold">Periode</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold">Urutan</th>
                    <th class="py-3 px-4 text-left text-sm font-semibold">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm text-gray-900">
                @forelse ($experiences as $experience)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 px-4 font-semibold">{{ $experience->title }}</td>
                        <td class="py-3 px-4 text-gray-700">{{ $experience->organization }}</td>
                        <td class="py-3 px-4 text-gray-700">{{ $experience->period }}</td>
                        <td class="py-3 px-4">{{ $experience->sort_order }}</td>
                        <td class="py-3 px-4">
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('post.experiences.edit', $experience) }}"
                                   class="inline-flex items-center justify-center min-h-[44px] px-3 py-1.5 rounded bg-blue-700 text-white font-semibold hover:bg-blue-800 transition">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('post.experiences.destroy', $experience) }}"
                                      onsubmit="return confirm('Hapus pengalaman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center justify-center min-h-[44px] px-3 py-1.5 rounded border border-red-700 bg-white text-red-700 font-semibold hover:bg-red-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 px-4 text-center text-gray-700">
                            Belum ada data pengalaman. Klik Tambah Pengalaman untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
