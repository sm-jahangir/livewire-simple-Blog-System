@props([
    'label' => null,
    'name' => '',
    'required' => false,
    'id' => null,
    'multiple' => false,
    'options' => [],
    'placeholder' => 'Select an option',
    'containerClass' => 'mb-20',
    'labelClass' => 'form-label label fs-16',
    'errorClass' => 'invalid-feedback',
    'icon' => null,
    'helpText' => null,
    'iconPosition' => 'left', // left, right
    'size' => 'default', // sm, default, lg
    'value' => null,
    'slim' => false, // new prop (true = SlimSelect, false = normal)
])


@php
    $selectId = $id ?? $name;
    $sizeClass = [
        'sm' => 'h-40 text-sm',
        'default' => 'h-55',
        'lg' => 'h-70 text-lg',
    ][$size] ?? 'h-55';

    $paddingClass = $icon ? ($iconPosition === 'left' ? 'ps-5' : 'pe-5') : '';
@endphp


<div class="{{ $containerClass }}">
    @if($label)
        <label for="{{ $selectId }}" class="{{ $labelClass }}">
            {!! $label !!}
            @if($required) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <div class="position-relative">
        <select id="{{ $selectId }}" name="{{ $name }}{{ $multiple ? '[]' : '' }}"
            {{ $multiple ? 'multiple' : '' }}
            {{ $attributes->merge(['class' => "form-select form-control {$sizeClass} {$paddingClass}"]) }}>

            @if(!$multiple)
                <option disabled {{ is_null($value) ? 'selected' : '' }} value="">{{ $placeholder }}</option>
            @endif

            @foreach ($options as $val => $text)
                <option value="{{ $val }}" {{ $value == $val ? 'selected' : '' }}>{{ $text }}</option>
            @endforeach
        </select>

        @error($name)
            <div class="{{ $errorClass }}">{{ $message }}</div>
        @enderror

        @if ($icon)
            <i class="{{ $icon }} position-absolute fs-20 text-gray-light"
                style="{{ $iconPosition === 'left' ? 'top: 13px; left: 15px;' : 'top: 13px; right: 15px;' }}"></i>
        @endif
    </div>

    @if($helpText)
        <div class="form-text text-muted mt-1">{{ $helpText }}</div>
    @endif

</div>


{{-- SlimSelect Assets (only if slim=true) --}}
@if($slim)
    @push('css')
        <script src="https://unpkg.com/slim-select@latest/dist/slimselect.min.js"></script>
        <link href="https://unpkg.com/slim-select@latest/dist/slimselect.css" rel="stylesheet">

        <style>
            /* Main select box */
            .ss-main {
                border-radius: 0.5rem;
                font-size: 1rem;
                min-height: 50px;
                font-size: 16px;
                padding: 0.5rem;
            }

            /* Dropdown options */
            .ss-option {
                padding: 0.5rem 1rem;
                cursor: pointer;
            }

            .ss-option:hover {
                background-color: #e0f2fe; /* light blue */
            }

            /* Selected multi items */
            .ss-multi .ss-placeholder {
                color: #6b7280; /* gray */
            }

            .ss-multi .ss-item {
                background-color: #3b82f6;
                color: white;
                border-radius: 0.25rem;
                padding: 0.2rem 0.5rem;
                margin: 0 0.2rem 0.2rem 0;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            new SlimSelect({
                select: '#{{ $selectId }}',
                placeholder: '{{ $placeholder }}',
                showSearch: true,
            })
        </script>
    @endpush
@endif
