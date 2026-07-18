@props([
    'class' => 'h-10 w-auto',
    'alt' => null,
])

@php
    $alt ??= __('conference.meta.title').' — '.__('conference.footer.organizer');
@endphp

<img
    src="{{ asset(ltrim(config('conference.logo', '/images/logo/logo.png'), '/')) }}"
    alt="{{ $alt }}"
    {{ $attributes->merge(['class' => $class]) }}
    width="185"
    height="182"
    decoding="async"
>
