@props([])

<div {{ $attributes->merge(['class' => 'conference-wrap max-w-7xl mx-auto px-6']) }}>
    {{ $slot }}
</div>
