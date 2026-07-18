@extends('layouts.conference')

@section('title', __('conference.nav.abstract'))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.abstract')" :subtitle="__('conference.pages.abstract.intro')" />
    <section class="py-12 md:py-16">
        <x-conference-wrap class="max-w-3xl space-y-6">
            <div class="rounded-lg border border-border bg-neutral p-4 text-sm space-y-2">
                <p><strong>{{ __('conference.pages.abstract.languages') }}</strong></p>
                <p class="text-muted">{{ __('conference.pages.abstract.deadline_note') }}</p>
                <a href="{{ url('/'.app()->getLocale().'/guidelines') }}" class="text-primary hover:underline inline-block">
                    {{ __('conference.cta.guidelines') }}
                </a>
            </div>
            @include('livewire.partials.persist-on-locale-switch')
            <livewire:abstract-submission-form />
        </x-conference-wrap>
    </section>
@endsection
