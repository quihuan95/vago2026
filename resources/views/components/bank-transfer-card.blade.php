@php
    $wire = config('conference.wire_transfer');
    $locale = app()->getLocale();
    $copyContent = str_replace(
        '{delegate_id}',
        $delegateId ?? 'VAGO26-…',
        $wire['description_'.$locale] ?? $wire['description_en']
    );
@endphp

<div
    class="rounded-lg border border-border bg-neutral p-6 space-y-4"
    x-data="{
        copied: null,
        async copy(text, key) {
            try {
                await navigator.clipboard.writeText(text);
                this.copied = key;
                setTimeout(() => { if (this.copied === key) this.copied = null }, 2000);
            } catch (e) {}
        }
    }"
>
    <h3 class="text-lg font-semibold text-secondary">{{ __('conference.pages.fees.bank_title') }}</h3>
    <p class="text-sm text-body">{{ __('conference.pages.fees.bank_warning') }}</p>

    <dl class="grid gap-3 text-sm">
        <div>
            <dt class="text-muted">{{ $locale === 'vi' ? 'Tên tài khoản' : 'Account name' }}</dt>
            <dd class="font-medium text-secondary">{{ $wire['account_name'] }}</dd>
        </div>
        <div>
            <dt class="text-muted">{{ $locale === 'vi' ? 'Số tài khoản' : 'Account number' }}</dt>
            <dd class="font-medium text-secondary flex flex-wrap items-center gap-3">
                <span>{{ $wire['account_number'] }}</span>
                <button
                    type="button"
                    class="btn-secondary text-xs py-1 px-2"
                    @click="copy(@js($wire['account_number']), 'account')"
                >
                    <span x-text="copied === 'account' ? (@js($locale === 'vi' ? 'Đã sao chép' : 'Copied')) : @js(__('conference.cta.copy_account'))"></span>
                </button>
            </dd>
        </div>
        <div>
            <dt class="text-muted">{{ $locale === 'vi' ? 'Ngân hàng' : 'Bank' }}</dt>
            <dd class="font-medium text-secondary">{{ $wire['bank_name'] }}</dd>
        </div>
        <div>
            <dt class="text-muted">{{ $locale === 'vi' ? 'Chi nhánh' : 'Branch' }}</dt>
            <dd class="font-medium text-secondary">{{ $wire['bank_branch'] }}</dd>
        </div>
        @if (! empty($showContent ?? true))
            <div>
                <dt class="text-muted">{{ $locale === 'vi' ? 'Nội dung chuyển khoản' : 'Transfer content' }}</dt>
                <dd class="font-medium text-secondary flex flex-wrap items-center gap-3">
                    <span>{{ $copyContent }}</span>
                    <button
                        type="button"
                        class="btn-secondary text-xs py-1 px-2"
                        @click="copy(@js($copyContent), 'content')"
                    >
                        <span x-text="copied === 'content' ? (@js($locale === 'vi' ? 'Đã sao chép' : 'Copied')) : @js(__('conference.cta.copy_content'))"></span>
                    </button>
                </dd>
            </div>
        @endif
    </dl>
</div>
