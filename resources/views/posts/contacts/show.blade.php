@extends('layouts.app')

@section('title', 'Detail Pesan Masuk')

@section('content')
<div class="max-w-3xl mx-auto py-5 sm:py-8 px-4 sm:px-6 lg:px-8 space-y-5">
    <div>
        <a href="{{ route('post.contacts.index') }}"
           class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md border border-gray-500 bg-white text-sm font-semibold text-gray-800 hover:bg-gray-100 active:bg-gray-200 transition">
            Kembali ke Daftar Pesan
        </a>
    </div>

    <article class="bg-white border border-gray-300 rounded-lg shadow-sm p-5 sm:p-7 space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-3 pb-4 border-b border-gray-200">
            <div>
                <h1 class="text-xl sm:text-2xl font-bold text-gray-900">{{ $contact->subject ?: '(Tanpa subjek)' }}</h1>
                <p class="text-sm text-gray-700 mt-1">
                    Dikirim pada {{ $contact->created_at->format('d M Y, H:i') }}
                </p>
            </div>
            <span class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold border bg-emerald-100 text-emerald-900 border-emerald-700">
                Sudah dibaca
            </span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="font-semibold text-gray-700">Nama Pengirim</dt>
                <dd class="text-gray-900 mt-0.5">{{ $contact->name }}</dd>
            </div>
            <div>
                <dt class="font-semibold text-gray-700">Alamat Email</dt>
                <dd class="text-gray-900 mt-0.5 break-all">{{ $contact->email }}</dd>
            </div>
        </dl>

        <div class="pt-4 border-t border-gray-200">
            <h2 class="text-sm font-semibold text-gray-700 mb-2">Isi Pesan</h2>
            <div class="p-4 rounded-md bg-gray-50 border border-gray-200 text-sm sm:text-base text-gray-900 whitespace-pre-line leading-relaxed">{{ $contact->message }}</div>
        </div>

        <div class="pt-2 flex flex-wrap items-center gap-3">
            <a href="mailto:{{ $contact->email }}?subject={{ rawurlencode('Re: ' . ($contact->subject ?: 'Pesan Portofolio')) }}"
               class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 transition">
                Balas via Email
            </a>
        </div>
    </article>
</div>
@endsection
