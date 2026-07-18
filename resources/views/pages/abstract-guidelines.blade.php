@extends('layouts.conference')

@section('title', __('conference.nav.abstract-guidelines'))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.abstract-guidelines')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap class="space-y-6 max-w-3xl">
            <x-conference-paragraph class="js-reveal-item text-lg">
                {{ __('conference.pages.abstract-guidelines.intro') }}
            </x-conference-paragraph>
            <a href="{{ url('/'.app()->getLocale().'/guidelines') }}" class="btn-primary js-reveal-item inline-flex">
                {{ __('conference.cta.guidelines') }}
            </a>
        </x-conference-wrap>
    </section>
@endsection
