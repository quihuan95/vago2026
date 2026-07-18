@extends('layouts.conference')

@section('title', __('conference.nav.transportation'))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.transportation')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap>
            <x-conference-paragraph class="js-reveal-item max-w-3xl text-lg text-muted">
                {{ __('conference.pages.transportation.intro') }}
            </x-conference-paragraph>
        </x-conference-wrap>
    </section>
@endsection
