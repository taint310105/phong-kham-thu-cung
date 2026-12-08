@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-brand-500 bg-brand-50 py-2 pe-4 ps-3 text-start text-base font-semibold text-brand-700 focus:border-brand-700 focus:bg-brand-100 focus:text-brand-800 focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full border-l-4 border-transparent py-2 pe-4 ps-3 text-start text-base font-medium text-slate-600 hover:border-brand-300 hover:bg-brand-50/60 hover:text-brand-700 focus:border-brand-300 focus:bg-brand-50/60 focus:text-brand-700 focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
