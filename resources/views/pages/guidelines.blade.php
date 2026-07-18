@extends('layouts.conference')

@section('title', __('conference.nav.guidelines'))

@section('content')
    @php
        $g = __('conference.pages.guidelines');
        $locale = app()->getLocale();
    @endphp
    <x-conference-hero-title :title="__('conference.nav.guidelines')" :subtitle="$g['intro']" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap class="space-y-14 max-w-4xl">
            <div class="js-reveal-item flex flex-wrap gap-3">
                <a href="{{ url('/'.$locale.'/abstract') }}" class="btn-primary">{{ __('conference.cta.abstract') }}</a>
            </div>

            @foreach (['submission', 'regulations_content'] as $key)
                <section class="js-reveal-item space-y-3">
                    <h2 class="text-xl font-semibold text-secondary">{{ $g[$key]['title'] }}</h2>
                    <ul class="list-disc pl-5 space-y-2 text-body">
                        @foreach ($g[$key]['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </section>
            @endforeach

            <section class="js-reveal-item space-y-4">
                <h2 class="text-xl font-semibold text-secondary">{{ $g['format_table']['title'] }}</h2>
                <div class="overflow-x-auto conference-table-wrap">
                    <table class="conference-table w-full text-left text-sm">
                        <tbody>
                            @foreach ($g['format_table']['rows'] as $row)
                                <tr>
                                    <th class="w-1/3">{{ $row['label'] }}</th>
                                    <td>{{ $row['value'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="js-reveal-item space-y-4">
                <h2 class="text-xl font-semibold text-secondary">{{ $g['length_limits']['title'] }}</h2>
                <div class="overflow-x-auto conference-table-wrap">
                    <table class="conference-table w-full text-left text-sm">
                        <tbody>
                            @foreach ($g['length_limits']['rows'] as $row)
                                <tr>
                                    <th class="w-1/3">{{ $row['label'] }}</th>
                                    <td>{{ $row['value'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <ul class="list-disc pl-5 space-y-2 text-body">
                    @foreach ($g['length_notes'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </section>

            @foreach (['cover'] as $key)
                <section class="js-reveal-item space-y-3">
                    <h2 class="text-xl font-semibold text-secondary">{{ $g[$key]['title'] }}</h2>
                    <ul class="list-disc pl-5 space-y-2 text-body">
                        @foreach ($g[$key]['items'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </section>
            @endforeach

            @foreach (['abstract_vi', 'abstract_en', 'full_paper'] as $key)
                <section class="js-reveal-item space-y-3">
                    <h2 class="text-xl font-semibold text-secondary">{{ $g[$key]['title'] }}</h2>
                    @if (! empty($g[$key]['limit']))
                        <p class="text-sm text-muted">{{ $g[$key]['limit'] }}</p>
                    @endif
                    <ul class="list-disc pl-5 space-y-2 text-body">
                        @foreach ($g[$key]['structure'] as $item)
                            <li>{{ $item }}</li>
                        @endforeach
                    </ul>
                </section>
            @endforeach

            <section class="js-reveal-item space-y-3">
                <h2 class="text-xl font-semibold text-secondary">{{ $g['presentation_notes']['title'] }}</h2>
                <ul class="list-disc pl-5 space-y-2 text-body">
                    @foreach ($g['presentation_notes']['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
            </section>

            <section class="js-reveal-item space-y-4">
                <h2 class="text-xl font-semibold text-secondary">{{ $g['references']['title'] }}</h2>
                <ul class="list-disc pl-5 space-y-2 text-body">
                    @foreach ($g['references']['items'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>
                @foreach ([
                    ['research_title', 'research_items'],
                    ['book_title', 'book_items'],
                    ['web_title', 'web_items'],
                ] as [$titleKey, $itemsKey])
                    <div class="pt-2">
                        <h3 class="font-medium text-secondary">{{ $g['references'][$titleKey] }}</h3>
                        <ul class="mt-2 list-disc pl-5 space-y-1 text-sm text-body">
                            @foreach ($g['references'][$itemsKey] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </section>

            <section class="js-reveal-item space-y-3 border-t border-border pt-8">
                <h2 class="text-xl font-semibold text-secondary">{{ $g['support']['title'] }}</h2>
                <x-conference-paragraph :bold-email="true">{{ $g['support']['body'] }}</x-conference-paragraph>
                <a href="{{ url('/'.$locale.'/abstract') }}" class="btn-primary inline-flex">{{ __('conference.cta.abstract') }}</a>
            </section>
        </x-conference-wrap>
    </section>
@endsection
