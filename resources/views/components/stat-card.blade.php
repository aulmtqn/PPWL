@props(['label', 'value', 'color' => 'text-blue-700', 'href' => null])

@if ($href)
    <a href="{{ $href }}" class="block bg-white rounded-lg border border-gray-300 shadow-sm p-5 hover:border-blue-700 hover:bg-gray-50 active:bg-gray-100 transition">
        <div class="text-sm font-semibold text-gray-700">{{ $label }}</div>
        <div class="text-3xl font-bold {{ $color }} mt-2">{{ $value }}</div>
    </a>
@else
    <div class="bg-white rounded-lg border border-gray-300 shadow-sm p-5">
        <div class="text-sm font-semibold text-gray-700">{{ $label }}</div>
        <div class="text-3xl font-bold {{ $color }} mt-2">{{ $value }}</div>
    </div>
@endif
