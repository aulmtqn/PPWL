@extends('layouts.app')

@section('title', 'Edit Pengalaman')

@section('content')
<div class="max-w-2xl mx-auto py-6 sm:py-8 px-4 space-y-5">
    <h1 class="text-2xl font-bold text-gray-900">Edit Pengalaman</h1>

    <form method="POST" action="{{ route('post.experiences.update', $experience) }}"
          class="bg-white rounded-lg border border-gray-300 shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-sm font-semibold text-gray-900 mb-1.5">Peran / Judul</label>
            <input type="text" name="title" id="title" value="{{ old('title', $experience->title) }}" required
                   class="w-full min-h-[44px] border border-gray-400 rounded-md px-3 py-2 text-gray-900">
            @error('title')
                <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="organization" class="block text-sm font-semibold text-gray-900 mb-1.5">Organisasi / Instansi</label>
            <input type="text" name="organization" id="organization" value="{{ old('organization', $experience->organization) }}" required
                   class="w-full min-h-[44px] border border-gray-400 rounded-md px-3 py-2 text-gray-900">
            @error('organization')
                <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="period" class="block text-sm font-semibold text-gray-900 mb-1.5">Periode</label>
                <input type="text" name="period" id="period" value="{{ old('period', $experience->period) }}" required
                       class="w-full min-h-[44px] border border-gray-400 rounded-md px-3 py-2 text-gray-900">
                @error('period')
                    <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="sort_order" class="block text-sm font-semibold text-gray-900 mb-1.5">Urutan Tampil</label>
                <input type="number" name="sort_order" id="sort_order" min="0" value="{{ old('sort_order', $experience->sort_order) }}"
                       class="w-full min-h-[44px] border border-gray-400 rounded-md px-3 py-2 text-gray-900">
                @error('sort_order')
                    <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-gray-900 mb-1.5">Deskripsi</label>
            <textarea name="description" id="description" rows="4"
                      class="w-full border border-gray-400 rounded-md px-3 py-2 text-gray-900">{{ old('description', $experience->description) }}</textarea>
            @error('description')
                <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-3 pt-1">
            <button type="submit"
                    class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                Perbarui Pengalaman
            </button>
            <a href="{{ route('post.experiences.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
