@props(['label' => 'Contact Us'])

<a
    href="{{ marketing_contact_url() }}"
    target="_blank"
    rel="noopener noreferrer"
    aria-label="{{ __('Contact Us on WhatsApp') }}"
    {{ $attributes->class(['inline-flex min-h-11 items-center']) }}
>{{ __($label) }}</a>
