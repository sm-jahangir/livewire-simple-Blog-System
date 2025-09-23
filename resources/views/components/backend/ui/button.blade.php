@props([
    'as' => 'button', // button or a
    'type' => 'button', // button, submit, reset
    'variant' => 'primary', // primary, secondary, danger, action
    'size' => 'md', // sm, md, lg
    'disabled' => false,
    'loading' => false, // livewire loading state
    'icon' => null, // optional icon class
    'iconPosition' => 'left', // left or right
    'class' => '',
])

@php
    // Bootstrap variants map
    $variantClasses = [
        'primary' => 'btn btn-primary text-white',
        'secondary' => 'btn btn-secondary text-white',
        'danger' => 'btn btn-danger text-white',
        'action' => 'btn btn-outline-primary',
    ];

    $sizeClasses = [
        'sm' => 'btn-sm',
        'md' => '',
        'lg' => 'btn-lg',
    ];

    $classes = collect([$variantClasses[$variant] ?? $variantClasses['primary'], $sizeClasses[$size] ?? '', $class])
        ->filter()
        ->implode(' ');
@endphp

@if ($as === 'a')
    <a {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon && $iconPosition === 'left')
            <i class="{{ $icon }} fw-bold text-light"></i>
        @endif

        {{ $slot }}

        @if ($icon && $iconPosition === 'right')
            <i class="{{ $icon }} fw-bold text-light"></i>
        @endif
    </a>
@else
    <button type="{{ $type }}" {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => $classes]) }}>
        {{-- Loading state for Livewire --}}
        @if ($loading)
            <span wire:loading wire:target="{{ $attributes->get('wire:click') }}">
                <span class="spinner-border spinner-border-sm me-1"></span>
            </span>
        @endif

        {{-- Left Icon --}}
        @if ($icon && $iconPosition === 'left')
            <i class="{{ $icon }} fw-bold text-light"></i>
        @endif

        {{ $slot }}

        {{-- Right Icon --}}
        @if ($icon && $iconPosition === 'right')
            <i class="{{ $icon }} fw-bold text-light"></i>
        @endif
    </button>
@endif
