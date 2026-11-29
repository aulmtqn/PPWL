@extends('layouts.app')

@section('title', 'Pesan Masuk')

@section('content')
@php
    $hasContactFilter = filled($search) || filled($status);
@endphp

<div class="max-w-7xl mx-auto py-5 sm:py-8 px-4 sm:px-6 lg:px-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Pesan Masuk</h1>
            <p class="text-sm text-gray-700 mt-1">
                Daftar kiriman formulir kontak pengunjung ({{ $unreadCount }} belum dibaca).
            </p>
        </div>
        <a href="{{ route('post.dashboard.index') }}"
           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition self-start sm:self-auto">
            Kembali ke Dashboard
        </a>
    </div>

    @if (! empty($filterError))
        <div role="alert" class="mb-4 p-3.5 bg-red-50 text-red-900 border border-red-600 rounded-lg text-sm flex flex-wrap items-center justify-between gap-3">
            <span>{{ $filterError }}</span>
            <a href="{{ route('post.contacts.index') }}"
               class="inline-flex items-center min-h-[44px] px-3 py-2 rounded-md border border-red-700 bg-white font-semibold text-red-900 hover:bg-red-100 active:bg-red-200 transition">
                Reset filter
            </a>
        </div>
    @endif

    <form id="contact-filter-form" method="GET" action="{{ route('post.contacts.index') }}"
          class="bg-white p-4 rounded-lg border border-gray-300 shadow-sm mb-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 items-end">
            <div>
                <label for="contact-search" class="block text-sm font-semibold text-gray-800 mb-1">Cari Pengirim atau Subjek</label>
                <input type="text"
                       id="contact-search"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Nama, email, atau subjek..."
                       class="w-full min-h-[44px] border border-gray-500 rounded-md px-3 py-2 text-gray-900 placeholder-gray-600 focus:border-blue-700 focus:ring-blue-700">
            </div>

            <div>
                <label for="contact-status" class="block text-sm font-semibold text-gray-800 mb-1">Status Baca</label>
                <select id="contact-status"
                        name="status"
                        class="w-full min-h-[44px] border border-gray-500 rounded-md px-3 py-2 text-gray-900 bg-white focus:border-blue-700 focus:ring-blue-700">
                    <option value="">Semua pesan</option>
                    <option value="unread" @selected($status === 'unread')>Belum dibaca</option>
                    <option value="read" @selected($status === 'read')>Sudah dibaca</option>
                </select>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="submit"
                        id="contact-filter-submit"
                        class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 disabled:bg-gray-500 transition">
                    Terapkan
                </button>

                @if ($hasContactFilter)
                    <a href="{{ route('post.contacts.index') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                        Reset
                    </a>
                @endif
            </div>
        </div>

        <p role="status" aria-live="polite" class="mt-3 pt-3 border-t border-gray-200 text-sm text-gray-800">
            <span class="font-bold text-gray-900">{{ $contacts->total() }}</span> pesan ditemukan
            @if ($hasContactFilter)
                <span class="text-gray-700">(filter aktif)</span>
            @endif
        </p>
    </form>

    <div class="md:hidden space-y-3">
        @forelse ($contacts as $contact)
            <article class="bg-white border border-gray-300 rounded-lg p-4 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="text-base font-bold text-gray-900 break-words">{{ $contact->name }}</h2>
                        <p class="text-xs text-gray-700 break-all">{{ $contact->email }}</p>
                    </div>
                    <span class="shrink-0 px-2.5 py-1 rounded text-xs font-semibold border
                        {{ $contact->is_read ? 'bg-emerald-100 text-emerald-900 border-emerald-700' : 'bg-amber-100 text-amber-900 border-amber-700' }}">
                        {{ $contact->is_read ? 'Sudah dibaca' : 'Belum dibaca' }}
                    </span>
                </div>

                <div class="text-sm text-gray-800">
                    <span class="font-semibold">Subjek:</span> {{ $contact->subject ?: '(Tanpa subjek)' }}
                </div>

                <div class="text-xs text-gray-700">
                    Waktu kirim: {{ $contact->created_at->format('d M Y, H:i') }}
                </div>

                <div class="pt-2 border-t border-gray-200">
                    <a href="{{ route('post.contacts.show', $contact) }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                        Buka Pesan
                    </a>
                </div>
            </article>
        @empty
            <div class="bg-white border border-gray-300 rounded-lg p-6 text-center space-y-3">
                <p class="text-sm font-semibold text-gray-900">
                    {{ $hasContactFilter ? 'Tidak ada pesan yang cocok dengan filter saat ini.' : 'Belum ada pesan masuk dari halaman kontak.' }}
                </p>
                @if ($hasContactFilter)
                    <a href="{{ route('post.contacts.index') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                        Reset Filter
                    </a>
                @else
                    <a href="{{ route('contact') }}"
                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                        Lihat Formulir Kontak
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    <div class="hidden md:block bg-white border border-gray-300 rounded-lg shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-900 text-white">
                    <tr>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold">Nama</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold">Email</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold">Subjek</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold">Waktu Kirim</th>
                        <th scope="col" class="px-4 py-3 text-left text-xs font-semibold">Status</th>
                        <th scope="col" class="px-4 py-3 text-right text-xs font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($contacts as $contact)
                        <tr class="{{ $contact->is_read ? 'bg-white' : 'bg-amber-50/40' }} hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm font-semibold text-gray-900">{{ $contact->name }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800">{{ $contact->email }}</td>
                            <td class="px-4 py-3 text-sm text-gray-800">{{ $contact->subject ?: '(Tanpa subjek)' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-700 whitespace-nowrap">{{ $contact->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-4 py-3 text-sm whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold border
                                    {{ $contact->is_read ? 'bg-emerald-100 text-emerald-900 border-emerald-700' : 'bg-amber-100 text-amber-900 border-amber-700' }}">
                                    {{ $contact->is_read ? 'Sudah dibaca' : 'Belum dibaca' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('post.contacts.show', $contact) }}"
                                   class="inline-flex items-center justify-center min-h-[44px] px-3.5 py-2 rounded-md bg-blue-700 text-xs font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                                    Buka
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-sm text-gray-800">
                                <p class="font-semibold text-gray-900 mb-2">
                                    {{ $hasContactFilter ? 'Tidak ada pesan yang cocok dengan filter saat ini.' : 'Belum ada pesan masuk dari halaman kontak.' }}
                                </p>
                                @if ($hasContactFilter)
                                    <a href="{{ route('post.contacts.index') }}"
                                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                                        Reset Filter
                                    </a>
                                @else
                                    <a href="{{ route('contact') }}"
                                       class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
                                        Lihat Formulir Kontak
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $contacts->links() }}
    </div>
</div>

<script>
    document.getElementById('contact-filter-form')?.addEventListener('submit', function () {
        const submitBtn = document.getElementById('contact-filter-submit');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Memuat...';
        }
    });
</script>
@endsection
