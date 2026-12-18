@props(['icon' => 'folder', 'title' => 'Belum ada data.'])

<div {{ $attributes->merge(['class' => 'empty-state']) }}>
    <x-icon :name="$icon" class="h-10 w-10" />
    <p style="margin-top:.4rem;font-family:var(--font-pixel);font-weight:700;">{{ $title }}</p>
    @if (trim($slot) !== '')
        <div style="margin-top:.3rem;font-size:.9rem;">{{ $slot }}</div>
    @endif
</div>
