@extends('layouts.conference')

@section('title', __('conference.nav.travel'))

@section('content')
    @php $locale = app()->getLocale(); @endphp
    <x-conference-hero-title :title="__('conference.nav.travel')" :subtitle="__('conference.pages.travel.intro')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap class="space-y-8">
            <p class="js-reveal-item text-muted">{{ __('conference.pages.travel.cards_intro') }}</p>
            <ul class="grid gap-4 sm:grid-cols-2">
                @foreach ([
                    'visa' => 'conference.nav.visa',
                    'transportation' => 'conference.nav.transportation',
                    'accommodation' => 'conference.nav.accommodation',
                    'about-vietnam-hanoi' => 'conference.nav.about_vietnam_hanoi',
                ] as $slug => $label)
                    <li class="js-reveal-item border-t border-border pt-4">
                        <a href="{{ url('/'.$locale.'/'.$slug) }}" class="text-lg font-medium text-secondary hover:text-primary">
                            {{ __($label) }}
                        </a>
                        <p class="mt-2 text-sm text-muted">{{ __('conference.pages.'.$slug.'.intro') }}</p>
                    </li>
                @endforeach
            </ul>
        </x-conference-wrap>
    </section>
@endsection
