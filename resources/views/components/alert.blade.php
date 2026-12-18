@props(['tone' => 'status'])

@php
    $icon = match ($tone) {
        'error' => 'alert',
        'errors' => 'alert',
        default => 'check',
    };
@endphp

<div {{ $attributes->merge(['class' => 'flash flash-'.$tone, 'role' => $tone === 'status' ? 'status' : 'alert']) }}>
    <x-icon :name="$icon" class="h-5 w-5" />
    <div>{{ $slot }}</div>
</div>
