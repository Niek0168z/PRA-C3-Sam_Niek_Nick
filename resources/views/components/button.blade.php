{{-- variant: primary (blauw) of secondary (wit) · size: normal of small --}}
@props(['href' => null, 'variant' => 'primary', 'size' => 'normal'])
@php
    $buttonClass = 'button button-'.$variant.($size === 'small' ? ' button-small' : '');
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $buttonClass]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => $buttonClass]) }}>{{ $slot }}</button>
@endif
