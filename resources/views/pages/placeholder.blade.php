@extends('layouts.conference')

@section('title', __('conference.nav.'.$page))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.'.$page)" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap>
            <x-conference-paragraph class="js-reveal-item max-w-3xl">
                {{ __('conference.pages.placeholder.body') }}
            </x-conference-paragraph>
        </x-conference-wrap>
    </section>
@endsection
