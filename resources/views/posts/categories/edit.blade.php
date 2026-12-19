@extends('layouts.app')

@section('title', 'Edit Kategori')

@section('content')
<div class="max-w-xl mx-auto py-6 sm:py-8 px-4 space-y-5">
    <h1 class="text-2xl font-bold text-gray-900">Edit Kategori</h1>

    <form method="POST" action="{{ route('post.categories.update', $category) }}"
          class="bg-white rounded-lg border border-gray-300 shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-semibold text-gray-900 mb-1.5">Nama Kategori</label>
            <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" required
                   class="w-full min-h-[44px] border border-gray-400 rounded-md px-3 py-2 text-gray-900">
            @error('name')
                <p class="text-red-700 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-3 pt-1">
            <button type="submit"
                    class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                Perbarui Kategori
            </button>
            <a href="{{ route('post.categories.index') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection
