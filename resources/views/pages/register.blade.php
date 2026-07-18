@extends('layouts.conference')

@section('title', __('conference.nav.register'))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.register')" :subtitle="__('conference.pages.register.intro')" />
    <section class="py-12 md:py-16">
        <x-conference-wrap class="max-w-3xl space-y-8">
            <p class="text-sm text-muted">{{ __('conference.pages.register.bank_hint') }}</p>
            <x-bank-transfer-card />
            <p class="text-sm">
                <a href="{{ url('/'.app()->getLocale().'/fees') }}" class="text-primary hover:underline">
                    {{ __('conference.nav.fees') }}
                </a>
            </p>
            @include('livewire.partials.persist-on-locale-switch')
            <livewire:registration-form />
        </x-conference-wrap>
    </section>
@endsection
