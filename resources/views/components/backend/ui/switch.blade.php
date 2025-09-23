@props([
    'label' => '',
    'name' => 'switch',
    'id' => null,
    'checked' => false,
    'helpText' => null,
    'disabled' => false,
    'inline' => false,   // নতুন prop, label + switch একই লাইনে আনতে
    'containerClass' => 'mb-20',
    'onText' => 'Active',
    'offText' => 'Inactive',
    'onChange' => null,  // Custom onChange event
])

@php
    $inputId = $id ?? $name;
@endphp

<div
    class="{{ $containerClass }}"
    x-data="{ checked: {{ old($name, $checked) ? 'true' : 'false' }} }"
>
    <div class="{{ $inline ? 'd-flex align-items-center justify-content-start' : '' }}">
        @if ($label)
            <label for="{{ $inputId }}" class="form-label mb-2 mb-md-0 me-3">
                {{ $label }}
            </label>
        @endif

        <div class="d-flex align-items-center gap-2">
            <label class="switch">
                <input
                    type="checkbox"
                    name="{{ $name }}"
                    id="{{ $inputId }}"
                    value="1"
                    x-model="checked"
                    @if ($disabled) disabled @endif
                    @if ($onChange) onchange="{{ $onChange }}" @endif
                >
                <span class="slider"></span>
            </label>

            {{-- Live on/off text --}}
            <span class="small fw-semibold"
                  :class="checked ? 'text-success' : 'text-muted'"
                  x-text="checked ? '{{ $onText }}' : '{{ $offText }}'"></span>
        </div>
    </div>

    @if ($helpText)
        <div class="form-text text-muted mt-1">{{ $helpText }}</div>
    @endif
</div>
@pushOnce('css')
<style>
    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 26px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background-color: #e0e0e0;
        transition: 0.3s;
        border-radius: 50px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 20px;
        width: 20px;
        left: 3px;
        bottom: 3px;
        background-color: #fff;
        transition: 0.3s;
        border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    input:checked + .slider {
        background-color: #4caf50;
    }

    input:checked + .slider:before {
        transform: translateX(24px);
    }

    input:disabled + .slider {
        background-color: #cfcfcf;
        cursor: not-allowed;
    }
</style>
@endpushOnce
