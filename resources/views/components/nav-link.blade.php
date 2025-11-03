@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-2 border-b-2 border-yellow-300 text-md font-semibold text-yellow-300 transition'
            : 'inline-flex items-center px-3 py-2 border-b-2 border-transparent text-md text-gray-200 hover:text-yellow-200 hover:border-yellow-200 transition';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
