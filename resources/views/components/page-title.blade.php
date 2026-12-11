@props(['title', 'subtitle' => null])
<div {{ $attributes->merge(['class' => 'page-title']) }}>
    <div class="page-title-text">
        <h1 class="page-title-heading">{{ $title }}</h1>
        @if ($subtitle)
            <p class="page-subtitle">{{ $subtitle }}</p>
        @endif
    </div>
    {{ $slot }}
</div>
