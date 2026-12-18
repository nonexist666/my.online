@props(['name', 'label', 'id' => null, 'type' => 'text', 'value' => null, 'hint' => null])

@php
    $fieldId = $id ?? 'field-'.$name;
@endphp

<label for="{{ $fieldId }}">{{ $label }}</label>
@if ($type === 'textarea')
    <textarea id="{{ $fieldId }}" name="{{ $name }}" {{ $attributes }}>{{ $value ?? $slot }}</textarea>
@else
    <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}" @if ($value !== null) value="{{ $value }}" @endif {{ $attributes }}>
@endif
@if ($hint)
    <small style="display:block;margin-top:.2rem;">{{ $hint }}</small>
@endif
