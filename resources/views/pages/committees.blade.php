@extends('layouts.conference')

@section('title', __('conference.nav.committees'))

@section('content')
    <x-conference-hero-title :title="__('conference.nav.committees')" :subtitle="__('conference.pages.committees.intro')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap class="space-y-12">
            <div>
                <h2 class="js-reveal-item text-2xl font-semibold text-secondary">{{ __('conference.pages.committees.mission_title') }}</h2>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach (__('conference.pages.committees.pillars') as $pillar)
                        <article class="js-reveal-item border-t border-border pt-6">
                            <h3 class="text-lg font-semibold text-secondary">{{ $pillar['title'] }}</h3>
                            <p class="mt-3 text-sm text-body leading-relaxed">{{ $pillar['body'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>

            <div class="js-reveal-item max-w-3xl">
                <h2 class="text-xl font-semibold text-secondary">{{ __('conference.pages.committees.vision_title') }}</h2>
                <ul class="mt-4 space-y-2 text-body list-disc pl-5">
                    @foreach (__('conference.pages.committees.vision') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="js-reveal-item max-w-3xl border-t border-border pt-8">
                <h2 class="text-xl font-semibold text-secondary">{{ __('conference.pages.committees.members_title') }}</h2>
                <p class="mt-3 text-muted">{{ __('conference.pages.committees.members_placeholder') }}</p>
            </div>
        </x-conference-wrap>
    </section>
@endsection
