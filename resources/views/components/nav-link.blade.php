@props(['active'])

@php
    $classes = $active
        ? 'block w-full px-4 py-2  bg-gray-100 text-hijau font-bold shadow'
        : 'block w-full px-4 py-2 hover:bg-white hover:text-hijau transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
