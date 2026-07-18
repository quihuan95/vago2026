@php
    $locale = app()->getLocale();
    $other = $locale === 'vi' ? 'en' : 'vi';
    $path = request()->path();
    $segments = explode('/', $path);
    if (($segments[0] ?? '') === $locale) {
        $segments[0] = $other;
    } else {
        array_unshift($segments, $other);
    }
    $switchUrl = url('/'.implode('/', array_filter($segments, fn ($s) => $s !== '')));
    $navSplit = \App\Support\ConferenceMenu::navTreeSplit();
    $navTree = \App\Support\ConferenceMenu::navTree();
    $leftCount = count($navSplit['left']);
@endphp

<header
    class="js-site-header sticky top-0 z-40 border-b border-border bg-page/90 backdrop-blur"
    x-data="{ open: false, desktopOpen: null }"
    @keydown.escape.window="open = false; desktopOpen = null"
>
    {{-- Mobile / tablet bar --}}
    <x-conference-wrap class="xl:hidden flex items-center justify-between gap-3 py-3">
        <button
            type="button"
            class="inline-flex items-center justify-center size-10 rounded-md border border-border text-secondary"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-controls="mobile-nav"
            aria-label="{{ __('conference.nav.menu') }}"
        >
            <span class="sr-only">{{ __('conference.nav.menu') }}</span>
            <svg x-show="!open" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h16" />
            </svg>
            <svg x-cloak x-show="open" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>

        <a href="{{ url('/'.$locale) }}" class="inline-flex items-center" aria-label="VAGO 2026">
            <x-conference-logo class="h-12 w-auto" />
            <span class="sr-only">VAGO 2026</span>
        </a>

        <div class="flex items-center gap-2 text-sm">
            <a
                href="{{ $switchUrl }}"
                class="text-secondary hover:text-primary px-1"
                onclick="window.dispatchEvent(new CustomEvent('persist-wizard-before-locale-switch'))"
            >
                {{ strtoupper($other) }}
            </a>
        </div>
    </x-conference-wrap>

    {{-- Desktop: menu | logo | menu + actions --}}
    <x-conference-wrap class="hidden xl:grid grid-cols-[1fr_auto_1fr] items-center gap-4 py-3">
        <nav class="flex flex-wrap items-center justify-end gap-x-0.5 gap-y-1 text-sm text-secondary" aria-label="Primary left">
            @foreach ($navSplit['left'] as $index => $item)
                <x-conference-nav-item :item="$item" :index="$index" :locale="$locale" align="left" />
            @endforeach
        </nav>

        <a href="{{ url('/'.$locale) }}" class="inline-flex items-center justify-center px-2" aria-label="VAGO 2026">
            <x-conference-logo class="h-14 w-auto" />
            <span class="sr-only">VAGO 2026</span>
        </a>

        <div class="flex items-center justify-between gap-3 min-w-0">
            <nav class="flex flex-wrap items-center justify-start gap-x-0.5 gap-y-1 text-sm text-secondary" aria-label="Primary right">
                @foreach ($navSplit['right'] as $index => $item)
                    <x-conference-nav-item
                        :item="$item"
                        :index="$index + $leftCount"
                        :locale="$locale"
                        align="right"
                    />
                @endforeach
            </nav>

            <div class="flex items-center gap-3 text-sm shrink-0 pl-2">
                <a
                    href="{{ $switchUrl }}"
                    class="text-secondary hover:text-primary"
                    onclick="window.dispatchEvent(new CustomEvent('persist-wizard-before-locale-switch'))"
                >
                    {{ strtoupper($other) }}
                </a>
                <a href="{{ url('/'.$locale.'/register') }}" class="btn-primary text-sm py-2 px-3">
                    {{ __('conference.cta.register') }}
                </a>
            </div>
        </div>
    </x-conference-wrap>

    <div
        id="mobile-nav"
        x-cloak
        x-show="open"
        x-transition.opacity
        class="xl:hidden border-t border-border bg-page max-h-[80vh] overflow-y-auto"
    >
        <x-conference-wrap class="flex flex-col gap-1 py-3 text-sm text-secondary">
            @foreach ($navTree as $item)
                @if (($item['type'] ?? '') === 'link')
                    <a
                        href="{{ \App\Support\ConferenceMenu::pageUrl($locale, $item['page']) }}"
                        class="py-2 hover:text-primary uppercase font-semibold"
                        @click="open = false"
                    >
                        {{ __($item['label_key']) }}
                    </a>
                @else
                    <p class="pt-3 pb-1 text-xs font-semibold uppercase tracking-wide text-muted">{{ __($item['label_key']) }}</p>
                    @foreach ($item['children'] ?? [] as $child)
                        <a
                            href="{{ \App\Support\ConferenceMenu::pageUrl($locale, $child['page']) }}"
                            class="py-2 pl-3 hover:text-primary uppercase font-semibold"
                            @click="open = false"
                        >
                            {{ __($child['label_key']) }}
                        </a>
                    @endforeach
                @endif
            @endforeach
            <a href="{{ url('/'.$locale.'/register') }}" class="btn-primary mt-2 text-center" @click="open = false">
                {{ __('conference.cta.register') }}
            </a>
        </x-conference-wrap>
    </div>
</header>
