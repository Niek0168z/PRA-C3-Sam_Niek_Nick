{{-- Placeholder voor het logo: vervang de svg door het echte logo (public/images/logo.svg). --}}
{{-- Formaat: small, medium of large --}}
@props(['size' => 'small'])
<span {{ $attributes->merge(['class' => 'logo logo-'.$size]) }}>
    <svg viewBox="0 0 24 24" class="logo-icon" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round" aria-hidden="true">
        <circle cx="12" cy="12" r="9.2" />
        <path d="M12 8.2l3.4 2.5-1.3 4h-4.2l-1.3-4z" fill="currentColor" />
        <path d="M12 8.2V3M15.4 10.7l5-1.6M14.1 14.7l3 4.2M9.9 14.7l-3 4.2M8.6 10.7l-5-1.6" />
    </svg>
</span>
