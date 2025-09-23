@props([
    'label' => 'Upload Files',
    'name' => 'files',
    'required' => false,
    'id' => null,
    'multiple' => true,
    'accept' => '', // e.g. "image/*" or ".jpg,.png"
    'containerClass' => 'form-group mb-4 only-file-upload',
    'labelClass' => 'label fs-16',
    'errorClass' => 'invalid-feedback',
    'helpText' => null,
])

@php
    $uploadId = $id ?? $name;
    $inputId = "upload-files-{$uploadId}";
    $containerId = "upload-container-{$uploadId}";
    $filesListId = "files-list-container-{$uploadId}";
@endphp

<div class="{{ $containerClass }}" id="file-upload-{{ $uploadId }}">
    @if($label)
        <label class="{{ $labelClass }}">
            {!! $label !!}
            @if($required) <span class="text-danger">*</span> @endif
        </label>
    @endif

    <div class="form-control h-100 text-center position-relative p-4 p-lg-5">
        <div class="product-upload">
            <label class="file-upload mb-0">
                <i class="ri-folder-image-line bg-primary bg-opacity-10 p-2 rounded-1 text-primary"></i>
                <span class="d-block text-body fs-14">
                    Drag and drop a file or
                    <span class="text-primary text-decoration-underline">Browse</span>
                </span>
            </label>
            <label class="position-absolute top-0 bottom-0 start-0 end-0 cursor" id="{{ $containerId }}">
                <input class="form__file d-none" id="{{ $inputId }}"
                    name="{{ $name }}{{ $multiple ? '[]' : '' }}" type="file"
                    @if ($multiple) multiple @endif
                    @if ($accept) accept="{{ $accept }}" @endif {{ $attributes }}>
            </label>
        </div>
    </div>

    <div id="{{ $filesListId }}"></div>

    @error($name)
        <div class="{{ $errorClass }}">{{ $message }}</div>
    @enderror

    @if ($helpText)
        <div class="form-text text-muted mt-1">{{ $helpText }}</div>
    @endif
</div>

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const input = document.querySelector('#{{ $inputId }}');
            const inputContainer = document.querySelector('#{{ $containerId }}');
            const listContainer = document.querySelector('#{{ $filesListId }}');
            const fileList = [];

            if (!input) return;

            // Utility: bind multiple events
            const multipleEvents = (element, eventNames, listener) => {
                eventNames.split(' ').forEach(event => {
                    element.addEventListener(event, listener, false);
                });
            };

            // Drag & drop highlighting
            multipleEvents(input, 'click dragstart dragover', () => {
                inputContainer.classList.add('active');
            });
            multipleEvents(input, 'dragleave dragend drop change', () => {
                inputContainer.classList.remove('active');
            });

            // File selection
            input.addEventListener('change', () => {
                const files = [...input.files];
                files.forEach(file => {
                    const fileURL = URL.createObjectURL(file);
                    fileList.push({
                        name: file.name,
                        url: fileURL
                    });
                });

                // Render preview list
                listContainer.innerHTML = '';
                fileList.forEach(file => {
                    const content = `
                <div class="form__files-container d-flex justify-content-between align-items-center mt-2 p-2 border rounded">
                    <span class="form__text">${file.name}</span>
                    <div>
                        <a class="form__icon ms-2 text-primary" href="${file.url}" target="_blank" title="Preview">&#128065;</a>
                    </div>
                </div>
            `;
                    listContainer.insertAdjacentHTML('beforeEnd', content);
                });
            });
        });
    </script>
@endpush
