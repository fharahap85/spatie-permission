@props(['href', 'active' => false])

@php
    $classes = ($active ?? false)
        ? 'flex items-center px-4 py-2 text-sm font-medium rounded-md bg-blue-700 text-white transition duration-150 ease-in-out'
        : 'flex items-center px-4 py-2 text-sm font-medium rounded-md text-gray-300 hover:bg-slate-700 hover:text-white transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['href' => $href, 'class' => $classes]) }}>
    {{ $slot }}
</a>