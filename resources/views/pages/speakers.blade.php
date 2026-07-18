@extends('layouts.conference')

@section('title', __('conference.nav.speakers'))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.speakers')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap class="space-y-8">
            @if ($speakers->isEmpty())
                <x-conference-paragraph class="js-reveal-item max-w-3xl text-lg text-muted">
                    {{ __('conference.pages.speakers.intro') }}
                </x-conference-paragraph>
            @else
                <ul class="grid gap-8 md:grid-cols-2">
                    @foreach ($speakers as $speaker)
                        <li class="js-reveal-item border-t border-border pt-6">
                            <h2 class="text-xl font-semibold text-secondary">{{ $speaker->name }}</h2>
                            <p class="text-sm text-primary mt-1">{{ $speaker->title }}</p>
                            <p class="text-sm text-muted">{{ $speaker->affiliation }}</p>
                            <p class="mt-3 text-body">{{ $speaker->bio() }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </x-conference-wrap>
    </section>
@endsection
