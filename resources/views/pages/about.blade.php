@extends('layouts.conference')

@section('title', __('conference.nav.about'))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.about')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap class="space-y-8 max-w-3xl">
            @foreach (__('conference.pages.about.intro.paragraphs') as $paragraph)
                <x-conference-paragraph class="js-reveal-item text-lg">
                    {{ $paragraph }}
                </x-conference-paragraph>
            @endforeach

            <ul class="js-reveal-item space-y-2 text-body list-disc pl-5">
                @foreach (__('conference.pages.about.highlights') as $item)
                    <li>{{ $item }}</li>
                @endforeach
            </ul>

            <div class="js-reveal-item pt-4">
                <a href="{{ url('/'.app()->getLocale().'/register') }}" class="btn-primary">{{ __('conference.cta.register') }}</a>
            </div>
        </x-conference-wrap>
    </section>
@endsection
