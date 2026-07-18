@extends('layouts.conference')

@section('title', __('conference.nav.about_vietnam_hanoi'))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.about_vietnam_hanoi')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap>
            <x-conference-paragraph class="js-reveal-item max-w-3xl text-lg text-muted">
                {{ __('conference.pages.about-vietnam-hanoi.intro') }}
            </x-conference-paragraph>
        </x-conference-wrap>
    </section>
@endsection
