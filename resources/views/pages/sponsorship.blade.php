@extends('layouts.conference')

@section('title', __('conference.nav.sponsorship'))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.sponsorship')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap class="space-y-6">
            <x-conference-paragraph class="js-reveal-item max-w-3xl text-lg text-muted">
                {{ __('conference.pages.sponsorship.intro') }}
            </x-conference-paragraph>
            <a class="js-reveal-item text-primary hover:underline text-sm" href="{{ url('/'.app()->getLocale().'/sponsorship-layout') }}">
                {{ __('conference.nav.sponsorship_layout') }}
            </a>
        </x-conference-wrap>
    </section>
@endsection
