@props([
    'item',
    'index',
    'locale',
    'align' => 'left', // left|right — dropdown alignment
])

@php
    $dropdownClass = $align === 'right'
        ? 'absolute right-0 top-full pt-1 min-w-[14rem]'
        : 'absolute left-0 top-full pt-1 min-w-[14rem]';
@endphp

@if (($item['type'] ?? '') === 'link')
    <a
        href="{{ \App\Support\ConferenceMenu::pageUrl($locale, $item['page']) }}"
        class="px-2 py-2 hover:text-primary transition-colors whitespace-nowrap uppercase font-semibold"
    >
        {{ __($item['label_key']) }}
    </a>
@else
    <div
        class="relative"
        @mouseenter="desktopOpen = {{ $index }}"
        @mouseleave="desktopOpen = null"
    >
        <button
            type="button"
            class="inline-flex items-center gap-1 px-2 py-2 hover:text-primary transition-colors whitespace-nowrap uppercase font-semibold"
            @click="desktopOpen = desktopOpen === {{ $index }} ? null : {{ $index }}"
            :aria-expanded="(desktopOpen === {{ $index }}).toString()"
        >
            {{ __($item['label_key']) }}
            <svg class="size-3.5 opacity-70" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd" />
            </svg>
        </button>
        <div
            x-cloak
            x-show="desktopOpen === {{ $index }}"
            x-transition.opacity
            class="{{ $dropdownClass }}"
        >
            <div class="rounded-md border border-border bg-page shadow-lg py-2 text-left">
                @foreach ($item['children'] ?? [] as $child)
                    <a
                        href="{{ \App\Support\ConferenceMenu::pageUrl($locale, $child['page']) }}"
                        class="block px-4 py-2 hover:bg-neutral hover:text-primary transition-colors uppercase font-semibold"
                    >
                        {{ __($child['label_key']) }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endif
