@props([
    'label' => null,
    'name' => '',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'rows' => 5,
    'cols' => 30,
    'wire' => null,
    'id' => null,
    'class' => '',
    'containerClass' => 'mb-20',
    'labelClass' => 'form-label label fs-16',
    'errorClass' => 'invalid-feedback',
    'helpText' => null,
    'icon' => null,
    'iconPosition' => 'left', // left, right
    'rich' => false, // CKEditor
    'height' => 200, // default
])

@php
    $textareaId = $id ?? $name;
    $wireAttr = $wire ? (str_starts_with($wire, 'model') ? [$wire => $name] : [$wire => true]) : [];
    $paddingClass = $icon ? ($iconPosition === 'left' ? 'ps-5' : 'pe-5') : '';
@endphp

<div class="{{ $containerClass }}">
    @if($label)
        <label for="{{ $textareaId }}" class="{{ $labelClass }}">{{ $label }}</label>
    @endif

    <div class="position-relative">
        <textarea
            name="{{ $name }}"
            id="{{ $textareaId }}"
            cols="{{ $cols }}"
            rows="{{ $rows }}"
            placeholder="{{ $placeholder }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($readonly) readonly @endif
            {{ $attributes->merge(['class' => "form-control py-3 {$paddingClass} {$class}"]) }}
            @foreach($wireAttr as $k => $v) wire:$k="{{ $v }}" @endforeach
        >{{ old($name, $value) }}</textarea>

        @if($icon)
            <i class="{{ $icon }} position-absolute fs-20 text-gray-light"
               style="{{ $iconPosition === 'left' ? 'top: 13px; left: 15px;' : 'top: 13px; right: 15px;' }}"></i>
        @endif

        @error($name)
            <div class="{{ $errorClass }}">{{ $message }}</div>
        @enderror
    </div>

    @if($helpText)
        <div class="form-text text-muted mt-1">{{ $helpText }}</div>
    @endif
</div>

@if($rich)
    @push('css')
        <style>
            #{{ $textareaId }} ~ .ck-editor .ck-editor__editable {
                min-height: {{ $height }}px;
                max-height: 600px;
                overflow-y: auto;
            }
        </style>
    @endpush

    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/41.0.0/classic/ckeditor.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                ClassicEditor
                    .create(document.querySelector('#{{ $textareaId }}'), {
                        toolbar: [
                            'heading', '|',
                            'bold', 'italic', 'underline', 'strikethrough', '|',
                            'link', 'blockQuote', 'code', '|',
                            'bulletedList', 'numberedList', 'outdent', 'indent', '|',
                            'insertTable', 'mediaEmbed', '|',
                            'undo', 'redo'
                        ],
                        image: {
                            toolbar: [
                                'imageTextAlternative',
                                'imageStyle:inline',
                                'imageStyle:block',
                                'imageStyle:side'
                            ]
                        },
                        table: {
                            contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells']
                        }
                    })
                    .catch(error => {
                        console.error("CKEditor error:", error);
                    });
            });
        </script>
    @endpush
@endif
