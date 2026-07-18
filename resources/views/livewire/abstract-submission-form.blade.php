<div class="space-y-8">
    @if ($submitted)
        <div class="rounded-lg border border-border bg-neutral p-8">
            <h2 class="text-2xl font-semibold text-secondary">{{ __('conference.abstract_success_page.title') }}</h2>
            <x-conference-paragraph class="mt-4" :bold-email="true">
                {{ __('conference.abstract_success_page.body', ['id' => $abstract_id]) }}
            </x-conference-paragraph>
        </div>
    @else
        <div class="text-sm text-muted">{{ __('conference.forms.abstract.step_of', ['step' => $step, 'total' => 4]) }}</div>

        @if ($step === 1)
            <div class="grid gap-4">
                <label class="block">
                    <span class="text-sm text-secondary">{{ __('conference.forms.abstract.fields.specialty') }}</span>
                    <select wire:model.live="specialty" class="mt-1 w-full border border-border rounded-md px-3 py-2 bg-white">
                        <option value="">—</option>
                        @foreach ($tracks as $code => $label)
                            <option value="{{ $code }}">{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('specialty') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </label>
                @if ($specialty === 'OTH')
                    <label class="block">
                        <span class="text-sm text-secondary">{{ __('conference.forms.abstract.fields.track_other') }}</span>
                        <input wire:model="track_other" type="text" class="mt-1 w-full border border-border rounded-md px-3 py-2 bg-white">
                        @error('track_other') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </label>
                @endif
            </div>
        @endif

        @if ($step === 2)
            <div class="grid gap-4">
                <label class="block">
                    <span class="text-sm text-secondary">{{ __('conference.forms.abstract.fields.title') }}</span>
                    <input wire:model="title" type="text" class="mt-1 w-full border border-border rounded-md px-3 py-2 bg-white">
                    @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </label>
                <label class="block">
                    <span class="text-sm text-secondary">{{ __('conference.forms.abstract.fields.authors') }}</span>
                    <textarea wire:model="authors" rows="3" class="mt-1 w-full border border-border rounded-md px-3 py-2 bg-white"></textarea>
                    @error('authors') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </label>
                <fieldset class="space-y-2">
                    <legend class="text-sm text-secondary">{{ __('conference.forms.abstract.fields.submission_type') }}</legend>
                    @foreach (['free_paper','case_report','poster'] as $value)
                        <label class="flex items-center gap-3">
                            <input type="radio" wire:model="submission_type" value="{{ $value }}" class="accent-primary">
                            <span>{{ __('conference.forms.abstract.submission_type_labels.'.$value) }}</span>
                        </label>
                    @endforeach
                    @error('submission_type') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </fieldset>
                <fieldset class="space-y-2">
                    <legend class="text-sm text-secondary">{{ __('conference.forms.abstract.fields.presentation_type') }}</legend>
                    @foreach (['oral','poster','either'] as $value)
                        <label class="flex items-center gap-3">
                            <input type="radio" wire:model="presentation_type" value="{{ $value }}" class="accent-primary">
                            <span>{{ __('conference.forms.abstract.presentation_type_labels.'.$value) }}</span>
                        </label>
                    @endforeach
                    @error('presentation_type') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </fieldset>
            </div>
        @endif

        @if ($step === 3)
            <div class="grid gap-4">
                @foreach (['email','phone','institution'] as $field)
                    <label class="block">
                        <span class="text-sm text-secondary">{{ __('conference.forms.abstract.fields.'.$field) }}</span>
                        <input wire:model="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" class="mt-1 w-full border border-border rounded-md px-3 py-2 bg-white">
                        @error($field) <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </label>
                @endforeach
                <label class="block">
                    <span class="text-sm text-secondary">{{ __('conference.forms.abstract.fields.country') }}</span>
                    <select wire:model="country" class="mt-1 w-full border border-border rounded-md px-3 py-2 bg-white">
                        <option value="">—</option>
                        @foreach ($countries as $code => $name)
                            <option value="{{ $code }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    @error('country') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                </label>
            </div>
        @endif

        @if ($step === 4)
            <label class="block">
                <span class="text-sm text-secondary">{{ __('conference.forms.abstract.fields.file') }}</span>
                <input type="file" wire:model="file" accept=".doc,.docx" class="mt-1 block w-full text-sm">
                @if ($file_path) <p class="text-xs text-muted mt-1">Uploaded</p> @endif
                @error('file') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
            </label>
        @endif

        <div class="flex flex-wrap gap-3 pt-4">
            @if ($step > 1)
                <button type="button" wire:click="previousStep" class="btn-secondary">{{ __('conference.forms.abstract.previous') }}</button>
            @endif
            @if ($step < 4)
                <button type="button" wire:click="nextStep" class="btn-primary">{{ __('conference.forms.abstract.next') }}</button>
            @else
                <x-form-wizard-submit-button wire:click="submit" type="button">
                    {{ __('conference.forms.abstract.submit') }}
                </x-form-wizard-submit-button>
            @endif
        </div>
    @endif
</div>
