@props([
    'action' => '#',
    'method' => 'POST', // GET, POST, PUT, DELETE
    'id' => null,
    'class' => '',
    'enctype' => null, // e.g., "multipart/form-data"
])

@php
    // HTML forms only support GET and POST, so for PUT/DELETE we add @method
    $methodOverride = strtoupper($method) !== 'GET' && strtoupper($method) !== 'POST' ? strtoupper($method) : null;
    $formMethod = strtoupper($method) === 'GET' ? 'GET' : 'POST';
@endphp

<form
    action="{{ $action }}"
    method="{{ $formMethod }}"
    id="{{ $id }}"
    class="{{ $class }}"
    @if($enctype) enctype="{{ $enctype }}" @endif
    {{ $attributes }}
>
    @csrf

    @if($methodOverride)
        @method($methodOverride)
    @endif

    {{ $slot }}
</form>
