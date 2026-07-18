<div class="space-y-8" x-data="{ dirty: false }" @input="dirty = true" @change="dirty = true" @beforeunload.window="if (dirty && !$wire.submitted) $event.returnValue = true">
    @if ($submitted)
        <div class="rounded-lg border border-border bg-neutral p-8">
            <h2 class="text-2xl font-semibold text-secondary">{{ __('conference.registration_success_page.title') }}</h2>
            <x-conference-paragraph class="mt-4" :bold-email="true">
                {{ __('conference.registration_success_page.body', ['id' => $delegate_id]) }}
            </x-conference-paragraph>
            @if ($payment_method === 'wire_transfer')
                <x-conference-paragraph class="mt-4">
                    {{ __('conference.registration_success_page.wire') }}
                </x-conference-paragraph>
            @endif
        </div>
    @else
        <div class="text-sm text-muted">{{ __('conference.forms.registration.'.$this->stepLabelKey()) }} · {{ $step }}/7</div>

        @if ($step === 1)
            <fieldset class="space-y-3">
                <legend class="font-medium text-secondary">{{ __('conference.forms.registration.step_category') }}</legend>
                @foreach (['invited_speaker', 'independent_delegate'] as $value)
                    <label class="flex items-center gap-3">
                        <input type="radio" wire:model="category" value="{{ $value }}" class="accent-primary">
                        <span>{{ __('conference.forms.registration.categories.'.$value) }}</span>
                    </label>
                @endforeach
                @error('category') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </fieldset>
        @endif

        @if ($step === 2)
            <div class="grid gap-4">
                <label class="block">
                    <span class="text-sm text-secondary">{{ __('conference.forms.registration.fields.academic_title') }}</span>
                    <select wire:model="academic_title" class="mt-1 w-full border border-border rounded-md px-3 py-2 bg-white">
                        <option value="">—</option>
                        @foreach (['Prof','AssocProf','Dr','Mr','Ms','Mrs'] as $t)
                            <option value="{{ $t }}">{{ __('conference.forms.registration.academic_titles.'.$t) }}</option>
                        @endforeach
                    </select>
                    @error('academic_title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </label>
                @foreach (['full_name','email','phone','institution'] as $field)
                    <label class="block">
                        <span class="text-sm text-secondary">{{ __('conference.forms.registration.fields.'.$field) }}</span>
                        <input wire:model="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" class="mt-1 w-full border border-border rounded-md px-3 py-2 bg-white">
                        @error($field) <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </label>
                @endforeach
                <label class="block">
                    <span class="text-sm text-secondary">{{ __('conference.forms.registration.fields.country') }}</span>
                    <select wire:model.live="country" class="mt-1 w-full border border-border rounded-md px-3 py-2 bg-white">
                        <option value="">—</option>
                        @foreach ($countries as $code => $name)
                            <option value="{{ $code }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('country') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </label>
            </div>
        @endif

        @if ($step === 3)
            <div class="grid gap-4">
                <fieldset class="space-y-3">
                    <legend class="text-sm text-secondary">{{ __('conference.forms.registration.fields.professional_title') }}</legend>
                    @foreach (['member','non_member'] as $value)
                        <label class="flex items-center gap-3">
                            <input type="radio" wire:model.live="professional_title" value="{{ $value }}" class="accent-primary">
                            <span>{{ __('conference.forms.registration.professional_titles.'.$value) }}</span>
                        </label>
                    @endforeach
                    @error('professional_title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </fieldset>
                <label class="block">
                    <span class="text-sm text-secondary">{{ __('conference.forms.registration.fields.identity') }}</span>
                    <input type="file" wire:model="identity" class="mt-1 block w-full text-sm">
                    @if ($identity_path) <p class="text-xs text-muted mt-1">Uploaded</p> @endif
                    @error('identity') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </label>
                <p class="text-sm text-muted">{{ __('conference.forms.registration.fields.amount') }}: {{ \App\Support\ConferenceFeeCalculator::formatAmount($feePreview) }} {{ \App\Support\ConferenceFeeCalculator::currency() }}</p>
            </div>
        @endif

        @if ($step === 4)
            <fieldset class="space-y-3">
                <legend class="font-medium text-secondary">{{ __('conference.forms.registration.step_payment') }}</legend>
                @foreach (['wire_transfer'] as $value)
                    <label class="flex items-center gap-3">
                        <input type="radio" wire:model.live="payment_method" value="{{ $value }}" class="accent-primary">
                        <span>{{ __('conference.forms.registration.payment_methods.'.$value) }}</span>
                    </label>
                @endforeach
                @error('payment_method') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                <div class="pt-4">
                    <x-bank-transfer-card :delegate-id="$delegate_id" />
                </div>
            </fieldset>
        @endif

        @if ($step === 5)
            <label class="block">
                <span class="text-sm text-secondary">{{ __('conference.forms.registration.fields.payment_proof') }}</span>
                <input type="file" wire:model="payment_proof" class="mt-1 block w-full text-sm">
                @if ($payment_proof_path) <p class="text-xs text-muted mt-1">Uploaded</p> @endif
                @error('payment_proof') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </label>
        @endif

        @if ($step === 6)
            <div class="rounded-lg border border-border p-6 bg-neutral space-y-2 text-sm">
                <p><strong>{{ __('conference.forms.registration.fields.full_name') }}:</strong> {{ $academic_title }} {{ $full_name }}</p>
                <p><strong>{{ __('conference.forms.registration.fields.email') }}:</strong> {{ $email }}</p>
                <p><strong>{{ __('conference.forms.registration.fields.country') }}:</strong> {{ $country }}</p>
                <p><strong>{{ __('conference.forms.registration.fields.amount') }}:</strong> {{ \App\Support\ConferenceFeeCalculator::formatAmount($amount_usd ?: $feePreview) }} {{ \App\Support\ConferenceFeeCalculator::currency() }}</p>
            </div>
        @endif

        <div class="flex flex-wrap gap-3 pt-4">
            @if ($step > 1)
                <button type="button" wire:click="previousStep" class="btn-secondary">{{ __('conference.forms.registration.previous') }}</button>
            @endif
            @if ($step < 6)
                <button type="button" wire:click="nextStep" class="btn-primary">{{ __('conference.forms.registration.next') }}</button>
            @else
                <x-form-wizard-submit-button wire:click="submit" type="button">
                    {{ __('conference.forms.registration.submit') }}
                </x-form-wizard-submit-button>
            @endif
        </div>
    @endif
</div>
