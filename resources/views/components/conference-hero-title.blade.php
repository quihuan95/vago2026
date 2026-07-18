@props(['title', 'subtitle' => null])

<section class="js-page-hero border-b border-border bg-neutral relative overflow-hidden">
    <div class="absolute inset-0 opacity-40 pointer-events-none conference-hero-glow" aria-hidden="true"></div>
    <x-conference-wrap class="relative py-14 md:py-20">
        <h1 class="conference-hero-title text-3xl md:text-5xl font-semibold text-secondary tracking-tight">
            {{ $title }}
        </h1>
        @if ($subtitle)
            <p class="mt-4 text-lg text-muted max-w-3xl">{{ $subtitle }}</p>
        @endif
    </x-conference-wrap>
</section>
