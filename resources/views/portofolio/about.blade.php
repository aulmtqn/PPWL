@extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')
<div class="max-w-7xl mx-auto py-6 sm:py-10 px-4 sm:px-6 lg:px-8 space-y-8">
    <section aria-labelledby="about-heading" class="bg-white rounded-lg border border-gray-300 shadow-sm p-6 sm:p-8 space-y-3">
        <h1 id="about-heading" class="text-2xl sm:text-3xl font-bold text-gray-900">Tentang Saya</h1>
        <p class="text-base text-gray-700 max-w-3xl leading-relaxed">
            Nama saya Aulia Muttaqin Lubis, mahasiswa Program Studi Teknologi Rekayasa Perangkat Lunak Universitas Gadjah Mada. Data pengalaman dan riwayat pendidikan di halaman ini di-cache untuk mempercepat pemuatan halaman.
        </p>
        <div class="pt-1 flex flex-wrap gap-3">
            <a href="{{ route('projects') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                Lihat Daftar Project
            </a>
            <a href="{{ route('contact') }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                Hubungi Saya
            </a>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section aria-labelledby="experiences-heading" class="bg-white rounded-lg border border-gray-300 shadow-sm p-6 space-y-4">
            <h2 id="experiences-heading" class="text-xl font-bold text-gray-900">Pengalaman</h2>

            @if ($experiences->isNotEmpty())
                <ol class="divide-y divide-gray-200">
                    @foreach ($experiences as $experience)
                        <li class="py-4 first:pt-0 last:pb-0 space-y-1">
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <h3 class="text-base font-bold text-gray-900">{{ $experience->title }}</h3>
                                <span class="text-xs font-semibold text-gray-700">{{ $experience->period }}</span>
                            </div>
                            <p class="text-sm font-semibold text-blue-700">{{ $experience->organization }}</p>
                            @if ($experience->description)
                                <p class="text-sm text-gray-700 leading-relaxed pt-1">{{ $experience->description }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="text-sm text-gray-700">
                    Belum ada data pengalaman tercatat. Tambahkan melalui menu Admin Pengalaman.
                </p>
            @endif
        </section>

        <section aria-labelledby="educations-heading" class="bg-white rounded-lg border border-gray-300 shadow-sm p-6 space-y-4">
            <h2 id="educations-heading" class="text-xl font-bold text-gray-900">Riwayat Pendidikan</h2>

            @if ($educations->isNotEmpty())
                <ol class="divide-y divide-gray-200">
                    @foreach ($educations as $education)
                        <li class="py-4 first:pt-0 last:pb-0 space-y-1">
                            <div class="flex flex-wrap items-baseline justify-between gap-2">
                                <h3 class="text-base font-bold text-gray-900">{{ $education->institution }}</h3>
                                <span class="text-xs font-semibold text-gray-700">{{ $education->period }}</span>
                            </div>
                            <p class="text-sm font-semibold text-blue-700">{{ $education->degree }}</p>
                            @if ($education->description)
                                <p class="text-sm text-gray-700 leading-relaxed pt-1">{{ $education->description }}</p>
                            @endif
                        </li>
                    @endforeach
                </ol>
            @else
                <p class="text-sm text-gray-700">
                    Belum ada data pendidikan tercatat. Tambahkan melalui menu Admin Pendidikan.
                </p>
            @endif
        </section>
    </div>
</div>
@endsection
