@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'type' => 'date', // "date", "time", or "datetime-local"
    'icon' => null,   // icon class like "ri-calendar-line" or "ri-time-line"
    'value' => null,
    'required' => false,
    'containerClass' => 'mb-20',
    'labelClass' => 'label',
    'inputClass' => 'form-control h-55 text-dark ps-5 h-58',
    'errorClass' => 'invalid-feedback',
    'helpText' => null,
])

@php
    $inputId = $id ?? $name;
    $defaultIcons = [
        'date' => 'ri-calendar-line',
        'time' => 'ri-time-line',
        'datetime-local' => 'ri-calendar-event-line',
    ];
    $iconClass = $icon ?? ($defaultIcons[$type] ?? 'ri-calendar-line');
@endphp

<div class="{{ $containerClass }}">
    <div class="form-group mb-0">
        @if($label)
            <label class="{{ $labelClass }}" for="{{ $inputId }}">
                {!! $label !!}
                @if($required) <span class="text-danger">*</span> @endif
            </label>
        @endif
        <div class="form-group position-relative">
            <input
                type="{{ $type }}"
                id="{{ $inputId }}"
                name="{{ $name }}"
                value="{{ old($name, $value) }}"
                class="{{ $inputClass }} @error($name) is-invalid @enderror"
                {{ $required ? 'required' : '' }}
                {{ $attributes }}
            >
            <i class="{{ $iconClass }} position-absolute top-50 translate-middle-y fs-20 text-gray-light ps-20"></i>
        </div>

        @error($name)
            <div class="{{ $errorClass }}">{{ $message }}</div>
        @enderror

        @if($helpText)
            <div class="form-text text-muted mt-1">{{ $helpText }}</div>
        @endif
    </div>
</div>
