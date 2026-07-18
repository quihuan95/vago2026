@extends('layouts.conference')

@section('title', __('conference.nav.sponsorship_layout'))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.sponsorship_layout')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap>
            <x-conference-paragraph class="js-reveal-item max-w-3xl text-lg text-muted">
                {{ __('conference.pages.sponsorship-layout.intro') }}
            </x-conference-paragraph>
        </x-conference-wrap>
    </section>
@endsection
