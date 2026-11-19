@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center min-h-[44px] w-full ps-3 pe-4 py-2 border-l-4 border-blue-700 text-start text-base font-semibold text-blue-800 bg-blue-50 hover:bg-blue-100 active:bg-blue-200 transition duration-150 ease-in-out'
            : 'flex items-center min-h-[44px] w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-800 hover:text-gray-900 hover:bg-gray-100 hover:border-gray-500 active:bg-gray-200 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
