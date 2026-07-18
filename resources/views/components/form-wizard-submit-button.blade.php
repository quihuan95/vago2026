@props(['label' => null])

<button
    type="submit"
    wire:loading.attr="disabled"
    wire:target="submit,nextStep"
    {{ $attributes->merge(['class' => 'btn-primary inline-flex items-center gap-2 disabled:opacity-60']) }}
>
    <span wire:loading.remove wire:target="submit,nextStep">{{ $label ?? $slot }}</span>
    <span wire:loading wire:target="submit,nextStep" class="inline-flex items-center gap-2">
        <span class="size-4 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
        …
    </span>
</button>
