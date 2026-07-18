@extends('layouts.conference')

@section('title', __('conference.nav.fees'))

@section('content')
    @php $locale = app()->getLocale(); @endphp
    <x-conference-hero-title :title="__('conference.nav.fees')" />
    <section class="js-reveal-section py-12 md:py-16">
        <x-conference-wrap class="space-y-10">
            <x-conference-paragraph class="js-reveal-item max-w-3xl">
                {{ __('conference.pages.fees.intro') }}
            </x-conference-paragraph>

            <div class="js-reveal-item overflow-x-auto conference-table-wrap">
                <table class="conference-table w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th>{{ __('conference.pages.fees.date') }}</th>
                            <th>{{ __('conference.pages.fees.audience') }}</th>
                            <th>{{ __('conference.pages.fees.fee1_label') }}</th>
                            <th>{{ __('conference.pages.fees.fee2_label') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (config('conference.registration_fees') as $row)
                            <tr>
                                <td>{{ $row['date_display_'.$locale] ?? $row['date_display_en'] }}</td>
                                <td>
                                    {{ $row['audience_'.$locale] ?? $row['audience_en'] }}
                                    @if (! empty($row['note_'.$locale] ?? $row['note_en'] ?? null))
                                        <p class="mt-1 text-xs text-muted">{{ $row['note_'.$locale] ?? $row['note_en'] }}</p>
                                    @endif
                                </td>
                                <td>{{ $row['fee1_'.$locale] ?? $row['fee1_en'] }}</td>
                                <td>{{ $row['fee2_'.$locale] ?? $row['fee2_en'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="js-reveal-item text-sm text-muted">{{ __('conference.pages.fees.provisional_note') }}</p>
            <p class="js-reveal-item text-sm text-muted">{{ __('conference.fees.note') }}</p>

            <div class="js-reveal-item max-w-2xl">
                <x-bank-transfer-card />
            </div>

            <div class="js-reveal-item">
                <a href="{{ url('/'.$locale.'/register') }}" class="btn-primary">{{ __('conference.cta.register') }}</a>
            </div>
        </x-conference-wrap>
    </section>
@endsection
