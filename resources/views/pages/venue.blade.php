@extends('layouts.conference')

@section('title', __('conference.nav.venue'))

@section('content')
    @php $locale = app()->getLocale(); @endphp
    <x-conference-hero-title :title="__('conference.nav.venue')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap class="space-y-10">
            <div class="js-reveal-item max-w-3xl space-y-4">
                <h2 class="text-2xl font-semibold text-secondary">{{ config('conference.venue.name_'.$locale) }}</h2>
                <p class="text-body">{{ config('conference.venue.address_'.$locale) }}</p>
                <x-conference-paragraph class="text-lg">
                    {{ __('conference.pages.venue.intro') }}
                </x-conference-paragraph>
            </div>

            <div class="js-reveal-item overflow-hidden rounded-lg border border-border aspect-[16/9] max-w-4xl bg-neutral">
                <iframe
                    title="{{ config('conference.venue.name_en') }}"
                    src="{{ config('conference.venue_maps_embed') }}"
                    class="h-full w-full"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>

            <div class="js-reveal-item flex flex-wrap gap-3">
                <a href="{{ config('conference.venue_maps_url') }}" target="_blank" rel="noopener noreferrer" class="btn-secondary">
                    {{ __('conference.cta.maps') }}
                </a>
                <a href="{{ url('/'.$locale.'/accommodation') }}" class="btn-secondary">
                    {{ __('conference.cta.accommodation') }}
                </a>
                <a href="{{ url('/'.$locale.'/register') }}" class="btn-primary">
                    {{ __('conference.cta.register') }}
                </a>
            </div>
        </x-conference-wrap>
    </section>
@endsection
