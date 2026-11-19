@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center min-h-[44px] px-2 pt-1 border-b-2 border-blue-700 text-sm font-semibold leading-5 text-gray-900 hover:text-blue-800 active:text-blue-900 transition duration-150 ease-in-out'
            : 'inline-flex items-center min-h-[44px] px-2 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-gray-700 hover:text-gray-900 hover:border-gray-500 active:bg-gray-50 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
