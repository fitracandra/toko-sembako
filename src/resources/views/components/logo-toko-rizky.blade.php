@props([
    'size' => 40,
    'light' => false,
    'showText' => true,
])

@php
    $bg = $light ? '#ffffff' : '#166534';
    $fg = $light ? '#166534' : '#ffffff';
    $dot = $light ? '#f59e0b' : '#fcd34d';
    $textClass = $light ? 'color: #ffffff;' : 'color: #166534;';
    $subTextClass = $light ? 'color: #dcfce7;' : 'color: #16a34a;';
@endphp

<div class="tr-logo-wrap">
    <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect width="40" height="40" rx="10" fill="{{ $bg }}" />
        <path d="M8 30 C8 30 12 16 20 16 C28 16 32 30 32 30" stroke="{{ $fg }}" stroke-width="2.5" stroke-linecap="round" fill="none" />
        <path d="M14 23 L20 16 L26 23" stroke="{{ $fg }}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
        <circle cx="20" cy="11" r="4" fill="{{ $dot }}" />
        <path d="M10 33 H30" stroke="{{ $fg }}" stroke-width="2.5" stroke-linecap="round" />
    </svg>

    @if($showText)
        <div class="tr-logo-text">
            <div class="tr-logo-title" style="{{ $textClass }}">Toko Rizky</div>
            <div class="tr-logo-subtitle" style="{{ $subTextClass }}">SISTEM POS</div>
        </div>
    @endif
</div>