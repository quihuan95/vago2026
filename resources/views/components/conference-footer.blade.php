<footer class="mt-20 bg-secondary text-white">
    <x-conference-wrap class="py-12 grid gap-8 md:grid-cols-3">
        <div>
            <a href="{{ url('/'.app()->getLocale()) }}" class="inline-flex items-center" aria-label="VAGO 2026">
                <x-conference-logo class="h-14 w-auto brightness-0 invert" />
            </a>
            <p class="mt-3 text-white/80 text-sm">{{ __('conference.footer.organizer') }}</p>
            <p class="mt-2 text-white/80 text-sm">{{ config('conference.dates.display_'.app()->getLocale(), config('conference.dates.display_en')) }}</p>
            <p class="text-white/80 text-sm">{{ config('conference.venue.name_'.app()->getLocale()) }}</p>
        </div>
        <div>
            <p class="font-medium">{{ __('conference.footer.secretariat') }}</p>
            <p class="mt-2 text-white/80 text-sm">
                <a class="hover:text-white" href="mailto:{{ config('conference.contact.email') }}">{{ config('conference.contact.email') }}</a>
            </p>
        </div>
        <div class="md:text-right text-sm text-white/70">
            <p>&copy; {{ date('Y') }} VAGO. {{ __('conference.footer.rights') }}</p>
        </div>
    </x-conference-wrap>
</footer>
