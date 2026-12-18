@props(['tone' => 'sky'])

<span {{ $attributes->merge(['class' => 'badge badge-'.$tone]) }}>{{ $slot }}</span>
