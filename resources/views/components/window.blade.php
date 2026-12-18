@props(['title', 'icon' => 'invitation'])

<section {{ $attributes->merge(['class' => 'win-window']) }}>
    <div class="win-titlebar">
        <x-icon :name="$icon" class="h-5 w-5" />
        <p class="win-title">{{ $title }}</p>
        <div class="win-titlebar-buttons" aria-hidden="true">
            <span class="win-titlebar-btn"><x-icon name="minimize" class="h-3 w-3" /></span>
            <span class="win-titlebar-btn"><x-icon name="maximize" class="h-3 w-3" /></span>
            <span class="win-titlebar-btn win-titlebar-btn--close"><x-icon name="close" class="h-3 w-3" /></span>
        </div>
    </div>
    <div class="win-body">
        {{ $slot }}
    </div>
</section>
