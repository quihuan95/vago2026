@extends('layouts.conference')

@section('title', __('conference.nav.welcome'))

@section('content')
    @php $locale = app()->getLocale(); @endphp

    <section class="js-home-hero js-hero-banner hero-kv relative overflow-hidden text-white">
        <div class="absolute inset-0 hero-kv-glow pointer-events-none" aria-hidden="true"></div>
        <div class="absolute inset-0 hero-kv-mesh opacity-40 pointer-events-none" aria-hidden="true"></div>

        <x-conference-wrap class="relative pt-16 pb-24 md:pt-20 md:pb-28">
            <div class="grid gap-12 lg:grid-cols-12 lg:gap-8 items-center">
                <div class="lg:col-span-7 space-y-6 text-left">
                    <div class="js-hero-logos flex flex-wrap items-center gap-4">
                        <div class="rounded-md bg-white/95 p-2 shadow-sm">
                            <x-conference-logo class="h-14 w-auto md:h-16" />
                        </div>
                        <span class="inline-flex items-center rounded-md border border-white/20 bg-white/5 px-3 py-1.5 text-xs font-medium tracking-wide text-white/80 backdrop-blur-sm">
                            {{ __('conference.pages.welcome.logo_partner') }}
                        </span>
                    </div>

                    <div class="space-y-3">
                        <p class="hero-kv-title text-sm md:text-base font-semibold tracking-[0.18em] uppercase text-accent">
                            {{ __('conference.pages.welcome.kv_title_vi') }}
                        </p>
                        <p class="text-xs md:text-sm font-medium tracking-[0.22em] uppercase text-white/75">
                            {{ __('conference.pages.welcome.kv_title_en') }}
                        </p>
                    </div>

                    <h1 class="hero-kv-event text-5xl md:text-7xl font-semibold tracking-tight leading-none">
                        {{ __('conference.pages.welcome.hero') }}
                    </h1>

                    <p class="text-base md:text-lg text-white/80 max-w-xl">
                        {{ config('conference.dates.display_short_'.$locale, config('conference.dates.display_short_en')) }}
                        · {{ config('conference.format.'.$locale) }}
                    </p>

                    <div class="pt-2 flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 text-left">
                        <a href="{{ url('/'.$locale.'/register') }}" class="btn-hero-primary w-full sm:w-auto">{{ __('conference.cta.register') }}</a>
                        <a href="{{ url('/'.$locale.'/abstract') }}" class="btn-hero-secondary w-full sm:w-auto">{{ __('conference.cta.abstract') }}</a>
                        <a href="{{ url('/'.$locale.'/guidelines') }}" class="text-sm text-accent underline underline-offset-4 hover:text-white sm:ml-1 py-2">
                            {{ __('conference.cta.guidelines') }}
                        </a>
                    </div>
                </div>

                <div class="js-hero-visual relative lg:col-span-5 min-h-[220px] md:min-h-[320px]" aria-hidden="true">
                    <svg class="hero-kv-figure mx-auto w-full max-w-md" viewBox="0 0 420 420" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="210" cy="210" r="150" stroke="url(#kvRing)" stroke-width="1.5" opacity="0.55" />
                        <circle cx="210" cy="210" r="110" stroke="url(#kvRing2)" stroke-width="1" stroke-dasharray="4 8" opacity="0.45" />
                        <path
                            d="M210 95c-38 28-62 70-62 118 0 52 28 88 62 112 34-24 62-60 62-112 0-48-24-90-62-118Z"
                            fill="url(#kvForm)"
                            opacity="0.85"
                        />
                        <ellipse cx="210" cy="200" rx="34" ry="42" fill="url(#kvCore)" opacity="0.9" />
                        <circle cx="210" cy="198" r="14" fill="var(--color-accent)" opacity="0.95" />
                        <circle cx="318" cy="128" r="3" fill="var(--color-accent)" />
                        <circle cx="96" cy="168" r="2.5" fill="var(--color-accent)" opacity="0.7" />
                        <circle cx="340" cy="250" r="2" fill="var(--color-accent)" />
                        <defs>
                            <linearGradient id="kvRing" x1="60" y1="60" x2="360" y2="360">
                                <stop stop-color="var(--color-accent)" />
                                <stop offset="1" stop-color="var(--color-purple)" />
                            </linearGradient>
                            <linearGradient id="kvRing2" x1="360" y1="80" x2="80" y2="340">
                                <stop stop-color="var(--color-primary)" />
                                <stop offset="1" stop-color="var(--color-accent)" />
                            </linearGradient>
                            <linearGradient id="kvForm" x1="148" y1="95" x2="272" y2="325">
                                <stop stop-color="var(--color-primary)" stop-opacity="0.35" />
                                <stop offset="1" stop-color="var(--color-accent)" stop-opacity="0.15" />
                            </linearGradient>
                            <radialGradient id="kvCore" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(210 200) rotate(90) scale(42 34)">
                                <stop stop-color="var(--color-accent)" />
                                <stop offset="1" stop-color="var(--color-primary)" stop-opacity="0.4" />
                            </radialGradient>
                        </defs>
                    </svg>
                </div>
            </div>
        </x-conference-wrap>

        <div class="js-hero-wave absolute inset-x-0 bottom-0 hero-kv-wave pointer-events-none" aria-hidden="true">
            <svg class="w-full h-12 md:h-16" viewBox="0 0 1440 80" preserveAspectRatio="none" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 48C180 16 360 8 540 24C720 40 900 72 1080 64C1260 56 1350 32 1440 24V80H0V48Z" fill="var(--color-page, #ffffff)" />
                <path d="M0 40C200 12 400 4 600 20C800 36 1000 68 1200 60C1320 56 1380 36 1440 28" stroke="currentColor" stroke-width="1.5" opacity="0.55" />
                <path d="M0 52C220 28 440 20 660 36C880 52 1100 76 1440 44" stroke="currentColor" stroke-width="1" opacity="0.28" />
            </svg>
        </div>
    </section>

    <section class="js-reveal-section py-16 md:py-20">
        <x-conference-wrap class="space-y-10">
            <x-conference-paragraph class="js-reveal-item text-lg max-w-3xl">
                {{ __('conference.pages.welcome.intro') }}
            </x-conference-paragraph>

            <dl class="js-reveal-item grid gap-6 md:grid-cols-2 max-w-4xl text-sm">
                <div>
                    <dt class="text-muted">{{ __('conference.pages.welcome.format_label') }}</dt>
                    <dd class="mt-1 font-medium text-secondary">{{ __('conference.pages.welcome.format_value') }}</dd>
                </div>
                <div>
                    <dt class="text-muted">{{ __('conference.pages.welcome.organizer_label') }}</dt>
                    <dd class="mt-1 font-medium text-secondary">{{ config('conference.organizer_'.$locale) }}</dd>
                </div>
                <div>
                    <dt class="text-muted">{{ __('conference.pages.welcome.venue_label') }}</dt>
                    <dd class="mt-1 font-medium text-secondary">
                        {{ config('conference.venue.name_'.$locale) }} — {{ config('conference.venue.address_'.$locale) }}
                    </dd>
                </div>
                <div>
                    <dt class="text-muted">{{ __('conference.pages.welcome.email_label') }}</dt>
                    <dd class="mt-1 font-medium text-secondary">
                        <a class="hover:text-primary" href="mailto:{{ config('conference.contact.email') }}">{{ config('conference.contact.email') }}</a>
                    </dd>
                </div>
            </dl>

            <p class="js-reveal-item text-body max-w-3xl">{{ __('conference.pages.welcome.audience') }}</p>

            <div class="js-reveal-item">
                <h2 class="text-xl font-semibold text-secondary">{{ __('conference.pages.welcome.quick_links_title') }}</h2>
                <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3 text-sm">
                    @foreach ([
                        'about', 'program', 'speakers', 'guidelines', 'register', 'travel',
                    ] as $link)
                        <li>
                            <a href="{{ \App\Support\ConferenceMenu::pageUrl($locale, $link) }}" class="text-primary hover:underline">
                                {{ __('conference.nav.'.$link) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </x-conference-wrap>
    </section>
@endsection
