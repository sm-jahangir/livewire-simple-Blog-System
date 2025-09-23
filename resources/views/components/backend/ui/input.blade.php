@props([
    'label' => null,
    'name' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'floating' => true,
    'wire' => null,
    'id' => null,
    'class' => '',
    'containerClass' => 'mb-20',
    'labelClass' => 'label fs-16 mb-2',
    'errorClass' => 'invalid-feedback',
    'helpText' => null,
    'icon' => null,
    'iconPosition' => 'left', // left, right
    'size' => 'default', // sm, default, lg
    'alpineData' => null,
])

@php
    $inputId = $id ?? $name;
    $sizeClass = [
        'sm' => 'h-40 text-sm',
        'default' => 'h-55',
        'lg' => 'h-70 text-lg',
    ][$size] ?? 'h-55';

    $paddingClass = $icon ? ($iconPosition === 'left' ? 'ps-5' : 'pe-5') : '';
    $wireAttr = $wire ? (str_starts_with($wire, 'model') ? [$wire => $name] : [$wire => true]) : [];
@endphp

<div class="{{ $containerClass }}" @if($alpineData) x-data="{{ $alpineData }}" @endif>
    @if($label)
        <label for="{{ $inputId }}" class="form-label {{ $labelClass }}">
            {!! $label !!}
            @if($required) <span class="text-danger">*</span> @endif
        </label>
    @endif
    @if($icon)
        <div class="position-relative">
            <input
                type="{{ $type }}"
                id="{{ $inputId }}"
                name="{{ $name }}"
                value="{{ old($name, $value) }}"
                placeholder="{{ $placeholder }}"
                @if($required) required @endif
                @if($disabled) disabled @endif
                @if($readonly) readonly @endif
                {{ $attributes->merge(['class' => "form-control {$paddingClass} {$sizeClass} {$class}"]) }}
                @foreach($wireAttr as $k => $v) wire:$k="{{ $v }}" @endforeach
            />

            @if(!$errors->has($name) && $value)
                <div class="valid-feedback">Looks good!</div>
            @endif

            <i class="{{ $icon }} position-absolute fs-20 text-gray-light"
               style="{{ $iconPosition === 'left' ? 'top: 13px; left: 15px;' : 'top: 13px; right: 15px;' }}"></i>

            @error($name)
                <div class="{{ $errorClass }}">{{ $message }}</div>
            @enderror
        </div>
    @else
        <div class="{{ $floating ? 'form-floating' : '' }}">
            <input
                type="{{ $type }}"
                id="{{ $inputId }}"
                name="{{ $name }}"
                value="{{ old($name, $value) }}"
                placeholder="{{ $placeholder }}"
                @if($required) required @endif
                @if($disabled) disabled @endif
                @if($readonly) readonly @endif
                {{ $attributes->merge(['class' => "form-control {$sizeClass} {$class}"]) }}
                @foreach($wireAttr as $k => $v) wire:$k="{{ $v }}" @endforeach
            />

            @if($floating)
                <label for="{{ $inputId }}">{{ $placeholder ?? $label }}</label>
            @endif

            @error($name)
                <div class="{{ $errorClass }}">{{ $message }}</div>
            @enderror
        </div>
    @endif

    @if($helpText)
        <div class="form-text text-muted mt-1">{{ $helpText }}</div>
    @endif
</div>


<?php

// <x-backend.form.input
//     name="project_name"
//     label="Project Name"
//     :floating="false"
//     placeholder="Write Project Name"
//     help-text="This is a help text."
//     wire:model="projectName"
// />

// icon="ri-user-line"
// iconPosition="left"
