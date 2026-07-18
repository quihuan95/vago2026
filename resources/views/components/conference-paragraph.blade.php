@props(['boldEmail' => false])

@php
    $content = $slot->toHtml();
    if ($boldEmail) {
        $content = preg_replace(
            '/([a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,})/',
            '<strong>$1</strong>',
            $content
        );
    }
@endphp

<p {{ $attributes->merge(['class' => 'conference-paragraph text-body leading-relaxed']) }}>
    {!! $content !!}
</p>
