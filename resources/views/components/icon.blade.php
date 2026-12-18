@props(['name', 'class' => 'h-5 w-5'])

@php
    $ink = '#0b0d12';

    $icons = [
        'start' => '
            <rect x="1" y="2" width="6" height="5" fill="#ff4d3d" stroke="'.$ink.'" stroke-width="1"/>
            <rect x="8" y="2" width="6" height="5" fill="#4ad13b" stroke="'.$ink.'" stroke-width="1"/>
            <rect x="1" y="8" width="6" height="5" fill="#2f8bff" stroke="'.$ink.'" stroke-width="1"/>
            <rect x="8" y="8" width="6" height="5" fill="#ffd23c" stroke="'.$ink.'" stroke-width="1"/>
            <rect x="2" y="3" width="2" height="1" fill="#ffb1a8"/>
            <rect x="9" y="3" width="2" height="1" fill="#c4f5a8"/>
            <rect x="2" y="9" width="2" height="1" fill="#b3e2ff"/>
            <rect x="9" y="9" width="2" height="1" fill="#fff2a1"/>
        ',
        'invitation' => '
            <rect x="1" y="3" width="14" height="10" fill="'.$ink.'"/>
            <rect x="2" y="4" width="12" height="8" fill="#ffffff"/>
            <polygon points="2,4 8,9 14,4" fill="#8fdcff"/>
            <polygon points="2,12 6,8 2,6" fill="#c9efff"/>
            <polygon points="14,12 10,8 14,6" fill="#c9efff"/>
            <rect x="7" y="8" width="2" height="2" fill="#ff3b30"/>
            <rect x="2" y="4" width="12" height="1" fill="#ffffff" opacity=".55"/>
        ',
        'guests' => '
            <rect x="3" y="2" width="5" height="5" fill="'.$ink.'"/>
            <rect x="4" y="3" width="3" height="3" fill="#ffd2a1"/>
            <rect x="2" y="7" width="7" height="6" fill="'.$ink.'"/>
            <rect x="3" y="8" width="5" height="4" fill="#2f8bff"/>
            <rect x="9" y="3" width="4" height="4" fill="'.$ink.'"/>
            <rect x="10" y="4" width="2" height="2" fill="#ffd2a1"/>
            <rect x="8" y="7" width="6" height="6" fill="'.$ink.'"/>
            <rect x="9" y="8" width="4" height="4" fill="#7ed957"/>
        ',
        'wishes' => '
            <rect x="1" y="2" width="14" height="9" fill="'.$ink.'"/>
            <rect x="2" y="3" width="12" height="7" fill="#eaf6ff"/>
            <polygon points="4,11 4,14 7,11" fill="'.$ink.'"/>
            <polygon points="5,11 5,12 6,11" fill="#eaf6ff"/>
            <rect x="4" y="5" width="6" height="1" fill="'.$ink.'"/>
            <rect x="4" y="7" width="4" height="1" fill="'.$ink.'"/>
            <rect x="10" y="5" width="2" height="3" fill="#ff3b30"/>
            <rect x="9" y="6" width="4" height="1" fill="#ff3b30"/>
        ',
        'recap' => '
            <rect x="3" y="2" width="10" height="12" fill="'.$ink.'"/>
            <rect x="4" y="3" width="8" height="10" fill="#ffffff"/>
            <rect x="5" y="1" width="6" height="3" fill="'.$ink.'"/>
            <rect x="6" y="2" width="4" height="1" fill="#c9d6e6"/>
            <rect x="5" y="9" width="2" height="3" fill="#2f8bff"/>
            <rect x="7" y="7" width="2" height="5" fill="#7ed957"/>
            <rect x="9" y="5" width="2" height="7" fill="#ff3b30"/>
        ',
        'quota' => '
            <rect x="4" y="2" width="8" height="12" fill="'.$ink.'"/>
            <rect x="2" y="4" width="12" height="8" fill="'.$ink.'"/>
            <rect x="5" y="3" width="6" height="10" fill="#ffd23c"/>
            <rect x="3" y="5" width="10" height="6" fill="#ffd23c"/>
            <rect x="5" y="3" width="4" height="2" fill="#fff2a1"/>
            <rect x="7" y="6" width="2" height="4" fill="#e08a00"/>
            <rect x="6" y="7" width="4" height="2" fill="#e08a00"/>
        ',
        'template' => '
            <rect x="1" y="2" width="14" height="12" fill="'.$ink.'"/>
            <rect x="2" y="3" width="12" height="10" fill="#8fdcff"/>
            <rect x="2" y="3" width="12" height="3" fill="#37a8ff"/>
            <rect x="2" y="7" width="12" height="6" fill="#7ed957"/>
            <rect x="11" y="4" width="2" height="2" fill="#ffe600"/>
            <rect x="3" y="10" width="4" height="2" fill="#3faa41"/>
            <rect x="8" y="7" width="2" height="5" fill="#2f9e44"/>
        ',
        'catalog' => '
            <rect x="1" y="3" width="7" height="3" fill="'.$ink.'"/>
            <rect x="1" y="5" width="14" height="9" fill="'.$ink.'"/>
            <rect x="2" y="4" width="5" height="2" fill="#f0a800"/>
            <rect x="2" y="6" width="12" height="7" fill="#ffd23c"/>
            <rect x="2" y="6" width="12" height="2" fill="#ffe98a"/>
            <rect x="3" y="9" width="6" height="2" fill="#f0a800"/>
        ',
        'settings' => '
            <rect x="6" y="1" width="4" height="3" fill="'.$ink.'"/>
            <rect x="6" y="12" width="4" height="3" fill="'.$ink.'"/>
            <rect x="1" y="6" width="3" height="4" fill="'.$ink.'"/>
            <rect x="12" y="6" width="3" height="4" fill="'.$ink.'"/>
            <rect x="3" y="3" width="10" height="10" fill="'.$ink.'"/>
            <rect x="4" y="4" width="8" height="8" fill="#c9d6e6"/>
            <rect x="6" y="6" width="4" height="4" fill="'.$ink.'"/>
            <rect x="7" y="7" width="2" height="2" fill="#ffffff"/>
            <rect x="4" y="4" width="3" height="1" fill="#ffffff"/>
        ',
        'logs' => '
            <rect x="2" y="2" width="12" height="12" fill="'.$ink.'"/>
            <rect x="3" y="3" width="10" height="10" fill="#ffffff"/>
            <rect x="3" y="3" width="10" height="3" fill="#2f8bff"/>
            <rect x="5" y="1" width="2" height="3" fill="'.$ink.'"/>
            <rect x="9" y="1" width="2" height="3" fill="'.$ink.'"/>
            <rect x="5" y="8" width="6" height="1" fill="'.$ink.'"/>
            <rect x="5" y="10" width="4" height="1" fill="'.$ink.'"/>
        ',
        'user' => '
            <rect x="5" y="1" width="6" height="6" fill="'.$ink.'"/>
            <rect x="6" y="2" width="4" height="4" fill="#ffd2a1"/>
            <rect x="2" y="8" width="12" height="6" fill="'.$ink.'"/>
            <rect x="3" y="9" width="10" height="4" fill="#2f8bff"/>
            <rect x="3" y="9" width="10" height="1" fill="#8fdcff"/>
        ',
        'logout' => '
            <rect x="2" y="1" width="7" height="14" fill="'.$ink.'"/>
            <rect x="3" y="2" width="5" height="12" fill="#c9d6e6"/>
            <rect x="6" y="7" width="1" height="2" fill="'.$ink.'"/>
            <rect x="8" y="6" width="6" height="4" fill="'.$ink.'"/>
            <polygon points="11,3 16,8 11,13" fill="'.$ink.'"/>
            <rect x="8" y="7" width="5" height="2" fill="#ff3b30"/>
            <polygon points="12,5 14,8 12,11" fill="#ff3b30"/>
        ',
        'dashboard' => '
            <rect x="1" y="2" width="14" height="10" fill="'.$ink.'"/>
            <rect x="2" y="3" width="12" height="8" fill="#8fdcff"/>
            <rect x="2" y="3" width="12" height="3" fill="#2f8bff"/>
            <rect x="7" y="12" width="2" height="2" fill="'.$ink.'"/>
            <rect x="4" y="13" width="8" height="2" fill="'.$ink.'"/>
            <rect x="4" y="13" width="8" height="1" fill="#c9d6e6"/>
        ',
        'trash' => '
            <rect x="6" y="1" width="4" height="2" fill="'.$ink.'"/>
            <rect x="3" y="2" width="10" height="2" fill="'.$ink.'"/>
            <rect x="2" y="4" width="12" height="2" fill="'.$ink.'"/>
            <rect x="4" y="6" width="8" height="9" fill="'.$ink.'"/>
            <rect x="5" y="7" width="6" height="7" fill="#c9d6e6"/>
            <rect x="6" y="8" width="1" height="5" fill="#6f8299"/>
            <rect x="8" y="8" width="1" height="5" fill="#6f8299"/>
        ',
        'plus' => '
            <rect x="6" y="2" width="4" height="12" fill="'.$ink.'"/>
            <rect x="2" y="6" width="12" height="4" fill="'.$ink.'"/>
            <rect x="7" y="3" width="2" height="10" fill="#7ed957"/>
            <rect x="3" y="7" width="10" height="2" fill="#7ed957"/>
        ',
        'upload' => '
            <rect x="2" y="10" width="12" height="4" fill="'.$ink.'"/>
            <rect x="3" y="11" width="10" height="2" fill="#ffd23c"/>
            <polygon points="8,1 13,6 10,6 10,10 6,10 6,6 3,6" fill="'.$ink.'"/>
            <polygon points="8,3 11,6 9,6 9,9 7,9 7,6 5,6" fill="#2f8bff"/>
        ',
        'download' => '
            <rect x="1" y="1" width="14" height="14" fill="'.$ink.'"/>
            <rect x="2" y="2" width="12" height="12" fill="#2f8bff"/>
            <rect x="4" y="2" width="7" height="5" fill="#eaf6ff"/>
            <rect x="9" y="3" width="2" height="3" fill="'.$ink.'"/>
            <rect x="4" y="9" width="8" height="5" fill="#eaf6ff"/>
            <rect x="5" y="10" width="6" height="1" fill="'.$ink.'"/>
            <rect x="2" y="2" width="12" height="1" fill="#8fdcff"/>
        ',
        'whatsapp' => '
            <rect x="1" y="2" width="14" height="10" fill="'.$ink.'"/>
            <rect x="2" y="3" width="12" height="8" fill="#25d366"/>
            <polygon points="4,12 4,15 7,12" fill="'.$ink.'"/>
            <polygon points="5,12 5,13 6,12" fill="#25d366"/>
            <rect x="5" y="3" width="2" height="1" fill="#a8f7c6"/>
            <rect x="5" y="5" width="2" height="2" fill="#ffffff"/>
            <rect x="5" y="7" width="2" height="2" fill="#ffffff"/>
            <rect x="6" y="8" width="2" height="2" fill="#ffffff"/>
            <rect x="8" y="7" width="2" height="2" fill="#ffffff"/>
            <rect x="9" y="5" width="2" height="2" fill="#ffffff"/>
        ',
        'copy' => '
            <rect x="4" y="2" width="10" height="11" fill="'.$ink.'"/>
            <rect x="5" y="3" width="8" height="9" fill="#ffe98a"/>
            <rect x="1" y="5" width="10" height="10" fill="'.$ink.'"/>
            <rect x="2" y="6" width="8" height="8" fill="#ffffff"/>
            <rect x="4" y="8" width="4" height="1" fill="'.$ink.'"/>
            <rect x="4" y="10" width="4" height="1" fill="'.$ink.'"/>
        ',
        'eye' => '
            <rect x="4" y="1" width="8" height="14" fill="'.$ink.'"/>
            <rect x="2" y="3" width="12" height="10" fill="'.$ink.'"/>
            <rect x="5" y="2" width="6" height="12" fill="#eaf6ff"/>
            <rect x="3" y="4" width="10" height="8" fill="#eaf6ff"/>
            <rect x="5" y="4" width="6" height="8" fill="#2f8bff"/>
            <rect x="4" y="5" width="8" height="6" fill="#2f8bff"/>
            <rect x="7" y="5" width="2" height="6" fill="'.$ink.'"/>
            <rect x="6" y="6" width="4" height="2" fill="'.$ink.'"/>
            <rect x="6" y="4" width="2" height="2" fill="#ffffff"/>
        ',
        'pencil' => '
            <polygon points="11,1 15,5 7,13 2,14 3,9" fill="'.$ink.'"/>
            <polygon points="11,3 13,5 6,12 4,12 4,10" fill="#ffd23c"/>
            <polygon points="3,14 4,11 6,13" fill="#ffd2a1"/>
        ',
        'globe' => '
            <rect x="3" y="1" width="10" height="14" fill="'.$ink.'"/>
            <rect x="1" y="3" width="14" height="10" fill="'.$ink.'"/>
            <rect x="4" y="2" width="8" height="12" fill="#2f8bff"/>
            <rect x="2" y="4" width="12" height="8" fill="#2f8bff"/>
            <rect x="4" y="4" width="3" height="2" fill="#7ed957"/>
            <rect x="9" y="3" width="2" height="3" fill="#7ed957"/>
            <rect x="5" y="8" width="4" height="2" fill="#7ed957"/>
            <rect x="10" y="8" width="2" height="4" fill="#7ed957"/>
            <rect x="7" y="2" width="1" height="12" fill="#8fdcff"/>
            <rect x="2" y="7" width="12" height="1" fill="#8fdcff"/>
        ',
        'alert' => '
            <polygon points="8,1 15,14 1,14" fill="'.$ink.'"/>
            <polygon points="8,4 13,13 3,13" fill="#ffe600"/>
            <rect x="7" y="6" width="2" height="4" fill="'.$ink.'"/>
            <rect x="7" y="11" width="2" height="1" fill="'.$ink.'"/>
        ',
        'heart' => '
            <rect x="2" y="3" width="4" height="3" fill="#ff3b30"/>
            <rect x="10" y="3" width="4" height="3" fill="#ff3b30"/>
            <rect x="1" y="5" width="14" height="4" fill="#ff3b30"/>
            <rect x="2" y="8" width="12" height="2" fill="#ff3b30"/>
            <rect x="4" y="10" width="8" height="2" fill="#ff3b30"/>
            <rect x="6" y="12" width="4" height="2" fill="#ff3b30"/>
            <rect x="3" y="4" width="2" height="2" fill="#ffd2cb"/>
            <rect x="7" y="5" width="2" height="2" fill="#ffd2cb"/>
        ',
        'calendar' => '
            <rect x="1" y="3" width="14" height="12" fill="'.$ink.'"/>
            <rect x="2" y="4" width="12" height="10" fill="#ffffff"/>
            <rect x="2" y="5" width="12" height="3" fill="#ff3b30"/>
            <rect x="4" y="1" width="2" height="4" fill="'.$ink.'"/>
            <rect x="10" y="1" width="2" height="4" fill="'.$ink.'"/>
            <rect x="4" y="9" width="2" height="2" fill="#2f8bff"/>
            <rect x="8" y="9" width="2" height="2" fill="#7ed957"/>
        ',
        'clock' => '
            <rect x="3" y="1" width="10" height="14" fill="'.$ink.'"/>
            <rect x="1" y="3" width="14" height="10" fill="'.$ink.'"/>
            <rect x="4" y="2" width="8" height="12" fill="#ffe600"/>
            <rect x="2" y="4" width="12" height="8" fill="#ffe600"/>
            <rect x="7" y="4" width="2" height="5" fill="'.$ink.'"/>
            <rect x="8" y="7" width="4" height="2" fill="'.$ink.'"/>
            <rect x="4" y="3" width="3" height="1" fill="#fff9c4"/>
        ',
        'music' => '
            <rect x="6" y="2" width="8" height="2" fill="'.$ink.'"/>
            <rect x="12" y="2" width="2" height="8" fill="'.$ink.'"/>
            <rect x="6" y="2" width="2" height="8" fill="'.$ink.'"/>
            <rect x="8" y="3" width="4" height="2" fill="#2f8bff"/>
            <rect x="4" y="9" width="5" height="4" fill="'.$ink.'"/>
            <rect x="10" y="8" width="5" height="4" fill="'.$ink.'"/>
            <rect x="5" y="10" width="3" height="2" fill="#2f8bff"/>
            <rect x="11" y="9" width="3" height="2" fill="#2f8bff"/>
        ',
        'map-pin' => '
            <rect x="5" y="1" width="6" height="8" fill="'.$ink.'"/>
            <rect x="3" y="3" width="10" height="4" fill="'.$ink.'"/>
            <polygon points="5,8 11,8 8,15" fill="'.$ink.'"/>
            <rect x="6" y="2" width="4" height="6" fill="#ff3b30"/>
            <rect x="4" y="4" width="8" height="2" fill="#ff3b30"/>
            <polygon points="6,9 10,9 8,13" fill="#ff3b30"/>
            <rect x="7" y="3" width="2" height="2" fill="#ffffff"/>
        ',
        'check' => '
            <polygon points="2,9 4,7 7,10 13,4 15,6 7,14" fill="'.$ink.'"/>
            <polygon points="3,9 4,8 7,11 13,5 14,6 7,13" fill="#7ed957"/>
        ',
        'search' => '
            <rect x="2" y="2" width="9" height="9" fill="'.$ink.'"/>
            <rect x="3" y="3" width="7" height="7" fill="#eaf6ff"/>
            <rect x="4" y="4" width="3" height="3" fill="#8fdcff"/>
            <rect x="10" y="9" width="3" height="3" fill="'.$ink.'"/>
            <rect x="12" y="11" width="4" height="4" fill="'.$ink.'"/>
        ',
        'external' => '
            <rect x="2" y="6" width="8" height="8" fill="'.$ink.'"/>
            <rect x="3" y="7" width="6" height="6" fill="#eaf6ff"/>
            <polygon points="8,2 14,2 14,8 12,8 12,5 7,10 5,8 10,3 8,3" fill="'.$ink.'"/>
            <polygon points="9,3 13,3 13,7 12,7 12,5 7,10 6,9 11,4 9,4" fill="#2f8bff"/>
        ',
        'key' => '
            <rect x="2" y="5" width="8" height="6" fill="'.$ink.'"/>
            <rect x="3" y="6" width="5" height="4" fill="#ffd23c"/>
            <rect x="4" y="7" width="2" height="2" fill="'.$ink.'"/>
            <rect x="9" y="7" width="6" height="2" fill="'.$ink.'"/>
            <rect x="10" y="7" width="4" height="1" fill="#ffd23c"/>
            <rect x="11" y="9" width="2" height="2" fill="'.$ink.'"/>
            <rect x="13" y="9" width="2" height="2" fill="'.$ink.'"/>
        ',
        'home' => '
            <polygon points="8,1 15,8 12,8 12,14 4,14 4,8 1,8" fill="'.$ink.'"/>
            <polygon points="8,4 12,8 11,8 11,13 5,13 5,8 4,8" fill="#ffe600"/>
            <rect x="7" y="9" width="2" height="4" fill="'.$ink.'"/>
        ',
        'minimize' => '
            <rect x="2" y="10" width="12" height="3" fill="'.$ink.'"/>
            <rect x="3" y="11" width="10" height="1" fill="#ffffff"/>
        ',
        'maximize' => '
            <rect x="1" y="1" width="14" height="14" fill="'.$ink.'"/>
            <rect x="2" y="2" width="12" height="12" fill="#ffffff"/>
            <rect x="3" y="3" width="10" height="10" fill="#c9d6e6"/>
            <rect x="2" y="2" width="12" height="2" fill="#ffffff"/>
        ',
        'restore' => '
            <rect x="4" y="2" width="10" height="9" fill="'.$ink.'"/>
            <rect x="5" y="3" width="8" height="7" fill="#ffffff"/>
            <rect x="2" y="6" width="9" height="8" fill="'.$ink.'"/>
            <rect x="3" y="7" width="7" height="5" fill="#c9d6e6"/>
            <rect x="3" y="7" width="7" height="1" fill="#ffffff"/>
        ',
        'close' => '
            <rect x="2" y="2" width="12" height="12" fill="none"/>
            <polygon points="3,3 5,3 8,6 11,3 13,3 13,5 10,8 13,11 13,13 11,13 8,10 5,13 3,13 3,11 6,8 3,5" fill="#ffffff"/>
        ',
        'sparkle' => '
            <rect x="7" y="1" width="2" height="14" fill="#ffffff"/>
            <rect x="1" y="7" width="14" height="2" fill="#ffffff"/>
            <rect x="4" y="4" width="2" height="2" fill="#ffe98a"/>
            <rect x="10" y="4" width="2" height="2" fill="#ffe98a"/>
            <rect x="4" y="10" width="2" height="2" fill="#ffe98a"/>
            <rect x="10" y="10" width="2" height="2" fill="#ffe98a"/>
        ',
    ];

    $icons['phone'] = $icons['whatsapp'];
    $icons['wa'] = $icons['whatsapp'];
    $icons['export'] = $icons['download'];
    $icons['import'] = $icons['upload'];
    $icons['edit'] = $icons['pencil'];
    $icons['delete'] = $icons['trash'];
    $icons['add'] = $icons['plus'];
    $icons['preview'] = $icons['eye'];
    $icons['folder'] = $icons['catalog'];
    $icons['gear'] = $icons['settings'];
    $icons['notes'] = $icons['logs'];
    $icons['chart'] = $icons['recap'];
    $icons['link'] = $icons['external'];

    $body = $icons[$name] ?? $icons['folder'];
@endphp

<svg
    {{ $attributes->merge(['class' => 'inline-block shrink-0 align-middle '.$class]) }}
    viewBox="0 0 16 16"
    fill="none"
    shape-rendering="crispEdges"
    aria-hidden="true"
    focusable="false"
>{!! $body !!}</svg>
