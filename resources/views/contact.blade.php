@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="max-w-xl mx-auto py-6 sm:py-10 px-4 sm:px-6">
    <div class="bg-white rounded-lg border border-gray-300 shadow-sm p-5 sm:p-7">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Hubungi Saya</h1>
        <p class="text-sm text-gray-700 mt-1 mb-5">
            Kirim pertanyaan atau pesan kolaborasi melalui formulir ini. Pengiriman dibatasi maksimal 3 pesan per menit.
        </p>

        @if (session('success'))
            <div role="status" class="mb-5 p-3.5 bg-emerald-100 text-emerald-900 border border-emerald-700 rounded-lg text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="mb-5 p-3.5 bg-red-50 text-red-900 border border-red-600 rounded-lg text-sm">
                <p class="font-semibold">Pesan belum terkirim. Periksa kolom yang ditandai di bawah ini.</p>
            </div>
        @endif

        <form id="contact-form" action="{{ route('contact.store') }}" method="POST" class="space-y-4" novalidate>
            @csrf

            <div>
                <label for="name" class="block text-sm font-semibold text-gray-800 mb-1">Nama</label>
                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name') }}"
                       maxlength="100"
                       required
                       autocomplete="name"
                       placeholder="Nama lengkap Anda"
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                       class="w-full min-h-[44px] border {{ $errors->has('name') ? 'border-red-700' : 'border-gray-500' }} rounded-md px-3 py-2 text-gray-900 placeholder-gray-600 focus:border-blue-700 focus:ring-blue-700">
                @error('name')
                    <p id="name-error" class="text-red-700 text-sm font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-800 mb-1">Email</label>
                <input type="email"
                       name="email"
                       id="email"
                       value="{{ old('email') }}"
                       maxlength="100"
                       required
                       autocomplete="email"
                       placeholder="nama@contoh.id"
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                       class="w-full min-h-[44px] border {{ $errors->has('email') ? 'border-red-700' : 'border-gray-500' }} rounded-md px-3 py-2 text-gray-900 placeholder-gray-600 focus:border-blue-700 focus:ring-blue-700">
                @error('email')
                    <p id="email-error" class="text-red-700 text-sm font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="subject" class="block text-sm font-semibold text-gray-800 mb-1">Subjek <span class="font-normal text-gray-700">(opsional)</span></label>
                <input type="text"
                       name="subject"
                       id="subject"
                       value="{{ old('subject') }}"
                       maxlength="200"
                       placeholder="Topik pesan"
                       @error('subject') aria-invalid="true" aria-describedby="subject-error" @enderror
                       class="w-full min-h-[44px] border {{ $errors->has('subject') ? 'border-red-700' : 'border-gray-500' }} rounded-md px-3 py-2 text-gray-900 placeholder-gray-600 focus:border-blue-700 focus:ring-blue-700">
                @error('subject')
                    <p id="subject-error" class="text-red-700 text-sm font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="message" class="block text-sm font-semibold text-gray-800 mb-1">Pesan</label>
                <textarea name="message"
                          id="message"
                          rows="5"
                          required
                          placeholder="Tulis isi pesan minimal 10 karakter..."
                          @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                          class="w-full border {{ $errors->has('message') ? 'border-red-700' : 'border-gray-500' }} rounded-md px-3 py-2 text-gray-900 placeholder-gray-600 focus:border-blue-700 focus:ring-blue-700">{{ old('message') }}</textarea>
                @error('message')
                    <p id="message-error" class="text-red-700 text-sm font-medium mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-1">
                <button type="submit"
                        id="contact-submit"
                        class="inline-flex items-center justify-center min-h-[44px] px-5 py-2.5 rounded-md bg-blue-700 text-sm font-semibold text-white hover:bg-blue-800 active:bg-blue-900 disabled:bg-gray-500 transition">
                    Kirim Pesan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('contact-form')?.addEventListener('submit', function () {
        const submitButton = document.getElementById('contact-submit');
        if (submitButton && !submitButton.disabled) {
            submitButton.disabled = true;
            submitButton.textContent = 'Mengirim pesan...';
        }
    });
</script>
@endsection
