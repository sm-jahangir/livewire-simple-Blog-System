@props([
    'label' => 'Slug',
    'name' => 'slug',
    'for' => null,          // input field ID to generate slug from
    'value' => '',
    'placeholder' => 'Enter slug',
    'required' => false,
    'readonly' => false,
    'floating' => true,
    'wire' => null,
    'id' => null,
    'class' => '',
    'containerClass' => 'mb-20',
    'labelClass' => 'label fs-16 mb-2',
    'errorClass' => 'invalid-feedback',
    'helpText' => null,
    'alpineData' => null,
])

@php
    $inputId = $id ?? $name;
    $wireAttr = $wire ? (str_starts_with($wire, 'model') ? [$wire => $name] : [$wire => true]) : [];
@endphp

<div class="{{ $containerClass }}" @if($alpineData) x-data="{{ $alpineData }}" @endif>
    @if($label)
        <label for="{{ $inputId }}" class="form-label {{ $labelClass }}">
            {!! $label !!}
            @if($required) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <div class="{{ $floating ? 'form-floating' : '' }}">
        <input
            type="text"
            id="{{ $inputId }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if($required) required @endif
            @if($readonly) readonly @endif
            {{ $attributes->merge(['class' => "form-control {$class}"]) }}
            @foreach($wireAttr as $k => $v) wire:$k="{{ $v }}" @endforeach
        />

        @if($floating)
            <label for="{{ $inputId }}">{{ $placeholder ?? $label }}</label>
        @endif

        @error($name)
            <div class="{{ $errorClass }}">{{ $message }}</div>
        @enderror
    </div>

    @if($helpText)
        <div class="form-text text-muted mt-1">{{ $helpText }}</div>
    @endif
</div>

@if($for)
    @once
        @push('scripts')
            <script>
                document.addEventListener("DOMContentLoaded", function () {
                    const sourceInput = document.getElementById(@json($for));
                    const slugInput = document.getElementById(@json($inputId));

                    if (sourceInput && slugInput) {
                        sourceInput.addEventListener("input", function () {
                            let slug = this.value
                                .toLowerCase()
                                .trim()
                                .replace(/[^a-z0-9\s-]/g, '')
                                .replace(/\s+/g, '-')
                                .replace(/-+/g, '-');

                            slugInput.value = slug;
                        });
                    }
                });
            </script>
        @endpush
    @endonce
@endif
