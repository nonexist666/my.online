@extends('layouts.public')

@section('title', $invitation->groom_nickname.' & '.$invitation->bride_nickname)

@php
    $catalogSlug = in_array($invitation->template?->catalog?->slug, ['aqua-glass', 'sky', 'dandelion', 'coral', 'chrome'], true)
        ? $invitation->template->catalog->slug
        : 'aqua-glass';

    $palette = array_merge(\App\Support\TemplateConfig::DEFAULT_PALETTE, $config['palette'] ?? []);
    $fontMap = [
        'helvetica' => 'Arial, Helvetica, sans-serif',
        'segoe' => "'Segoe UI', Tahoma, Geneva, sans-serif",
        'grotesk' => "var(--font-grotesk), 'Segoe UI', sans-serif",
        'pixel' => "var(--font-pixel), 'Courier New', monospace",
        'serif' => "var(--font-serif), Georgia, 'Times New Roman', serif",
    ];
    $tplFont = $fontMap[$config['font'] ?? 'helvetica'] ?? $fontMap['helvetica'];
    $glass = max(0.0, min(1.0, (float) ($config['glass'] ?? 0.6)));

    $visibleSections = [];
    foreach (($config['sections'] ?? []) as $section) {
        $visibleSections[(string) ($section['key'] ?? '')] = (bool) ($section['visible'] ?? true);
    }
    $show = fn (string $key): bool => $visibleSections[$key] ?? true;

    $coverUrl = \App\Support\Media::url($invitation->cover_photo, 1600);
    $coverSrcset = \App\Support\Media::srcset($invitation->cover_photo);
    $galleries = $invitation->galleries->take(10);
    $events = $invitation->events;
    $countdownEvent = $events->first(fn ($event) => $event->starts_at?->isFuture()) ?? $events->first();
    $dateLabel = $countdownEvent?->starts_at?->locale('id')->translatedFormat('l, j F Y') ?? '';
    $remaining = $countdownEvent ? max(0, $countdownEvent->starts_at->getTimestamp() - now()->getTimestamp()) : 0;
    $remainingUnits = [
        'days' => intdiv($remaining, 86400),
        'hours' => intdiv($remaining % 86400, 3600),
        'minutes' => intdiv($remaining % 3600, 60),
        'seconds' => $remaining % 60,
    ];

    $musicUrl = trim((string) $invitation->music_url);
    $youtubeId = null;
    if ($musicUrl !== '' && preg_match('~(?:youtu\.be/|v=|embed/|shorts/)([A-Za-z0-9_-]{11})~', $musicUrl, $matches)) {
        $youtubeId = $matches[1];
    }
    $hasMusic = $show('music') && $musicUrl !== '';
@endphp

@section('catalog', $catalogSlug)

@push('styles')
    <style>
        :root {
            --tpl-sky: {{ $palette['sky'] }};
            --tpl-surface: {{ $palette['surface'] }};
            --tpl-accent: {{ $palette['accent'] }};
            --tpl-ink: {{ $palette['ink'] }};
            --tpl-glass: {{ $glass }};
            --tpl-font: {!! $tplFont !!};
        }
    </style>
@endpush

@section('content')
    <div class="pub">
        <div class="pub-bg" aria-hidden="true">
            <span class="pub-sun"></span>
            <svg class="pub-cloud pub-cloud-1" viewBox="0 0 220 90" role="presentation">
                <ellipse cx="70" cy="60" rx="62" ry="26" />
                <ellipse cx="120" cy="42" rx="48" ry="32" />
                <ellipse cx="168" cy="62" rx="46" ry="22" />
            </svg>
            <svg class="pub-cloud pub-cloud-2" viewBox="0 0 220 90" role="presentation">
                <ellipse cx="64" cy="58" rx="54" ry="24" />
                <ellipse cx="118" cy="44" rx="46" ry="30" />
                <ellipse cx="164" cy="60" rx="42" ry="20" />
            </svg>
            <svg class="pub-cloud pub-cloud-3" viewBox="0 0 220 90" role="presentation">
                <ellipse cx="66" cy="58" rx="52" ry="22" />
                <ellipse cx="118" cy="46" rx="42" ry="26" />
                <ellipse cx="160" cy="60" rx="38" ry="18" />
            </svg>
            <span class="pub-grass"></span>
            <span class="pub-bubble pub-bubble-1"></span>
            <span class="pub-bubble pub-bubble-2"></span>
            <span class="pub-bubble pub-bubble-3"></span>
            <span class="pub-bubble pub-bubble-4"></span>
            <span class="pub-bubble pub-bubble-5"></span>
            <span class="pub-bubble pub-bubble-6"></span>
        </div>

        @if ($isPreview)
            <div class="pub-preview-bar" role="status">
                <x-icon name="eye" class="h-4 w-4" />
                <strong>Mode Pratinjau</strong>
                <span>Kunjungan tidak dicatat.</span>
            </div>
        @endif

        @if (session('status') || session('error') || $errors->any())
            <div class="pub-shell" style="padding-bottom:0;padding-top:0.7rem">
                <div class="pub-flash-wrap">
                    @if (session('status'))
                        <div class="flash flash-status" role="status">
                            <x-icon name="check" class="h-5 w-5" />
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="flash flash-error" role="alert">
                            <x-icon name="alert" class="h-5 w-5" />
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="flash flash-errors" role="alert">
                            <x-icon name="alert" class="h-5 w-5" />
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <div class="pub-shell">
            <header class="pub-cover">
                @if ($coverUrl)
                    <img
                        class="pub-cover-photo"
                        src="{{ $coverUrl }}"
                        srcset="{{ $coverSrcset }}"
                        sizes="(min-width: 768px) 46rem, 100vw"
                        alt="Foto {{ $invitation->coupleLabel() }}"
                        decoding="async"
                    >
                @endif

                <div class="pub-cover-card">
                    <span class="pub-cover-kicker">Undangan Pernikahan</span>
                    <h1 class="pub-cover-names">
                        {{ $invitation->groom_nickname }} <span class="pub-cover-amp">&amp;</span> {{ $invitation->bride_nickname }}
                    </h1>
                    @if ($dateLabel !== '')
                        <p class="pub-cover-date">
                            <x-icon name="calendar" class="h-4 w-4" />
                            <span>{{ $dateLabel }}</span>
                        </p>
                    @endif
                    @if ($guest)
                        <p class="pub-guest-chip">Kepada Yth. {{ $guest->name }}</p>
                    @endif
                    <div class="pub-cover-actions">
                        <a
                            href="#mempelai"
                            class="pub-btn"
                            @if ($hasMusic) data-music-start @endif
                        >Buka Undangan</a>
                    </div>
                </div>
            </header>

            @if ($show('couple'))
                <section class="pub-section" id="mempelai" data-reveal>
                    <div class="pub-panel">
                        <span class="pub-kicker">Mempelai</span>
                        <h2 class="pub-heading">{{ $invitation->groom_nickname }} &amp; {{ $invitation->bride_nickname }}</h2>
                        <p class="pub-lead">Dengan penuh sukacita kami mengundang Anda untuk menyaksikan hari bahagia putra-putri kami.</p>

                        <div class="pub-couple">
                            <article class="pub-person">
                                <p class="pub-person-role">Mempelai Pria</p>
                                <h3 class="pub-person-name">{{ $invitation->groom_name }}</h3>
                                <p class="pub-person-parents">Putra dari {{ $invitation->groom_parents }}</p>
                            </article>
                            <div class="pub-couple-amp" aria-hidden="true"><x-icon name="heart" class="h-7 w-7" /></div>
                            <article class="pub-person">
                                <p class="pub-person-role">Mempelai Wanita</p>
                                <h3 class="pub-person-name">{{ $invitation->bride_name }}</h3>
                                <p class="pub-person-parents">Putri dari {{ $invitation->bride_parents }}</p>
                            </article>
                        </div>
                    </div>
                </section>
            @endif

            @if ($show('countdown') && $countdownEvent)
                <section class="pub-section" data-reveal>
                    <div class="pub-panel" style="text-align:center">
                        <span class="pub-kicker">Hitung Mundur</span>
                        <h2 class="pub-heading">Menuju Hari Bahagia</h2>
                        <div class="pub-countdown" data-countdown data-until="{{ $countdownEvent->starts_at->toIso8601String() }}">
                            <div class="pub-count-cell">
                                <span class="pub-count-value" data-unit="days">{{ $remainingUnits['days'] }}</span>
                                <span class="pub-count-unit">Hari</span>
                            </div>
                            <div class="pub-count-cell">
                                <span class="pub-count-value" data-unit="hours">{{ str_pad((string) $remainingUnits['hours'], 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="pub-count-unit">Jam</span>
                            </div>
                            <div class="pub-count-cell">
                                <span class="pub-count-value" data-unit="minutes">{{ str_pad((string) $remainingUnits['minutes'], 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="pub-count-unit">Menit</span>
                            </div>
                            <div class="pub-count-cell">
                                <span class="pub-count-value" data-unit="seconds">{{ str_pad((string) $remainingUnits['seconds'], 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="pub-count-unit">Detik</span>
                            </div>
                        </div>
                        <p class="pub-count-done" data-countdown-done @if ($remaining > 0) hidden @endif>Hari bahagia telah tiba.</p>
                    </div>
                </section>
            @endif

            @if ($show('events') && $events->isNotEmpty())
                <section class="pub-section" data-reveal>
                    <div class="pub-panel">
                        <span class="pub-kicker">Acara</span>
                        <h2 class="pub-heading">Rangkaian Acara</h2>

                        <div class="pub-events">
                            @foreach ($events as $event)
                                <article class="pub-event">
                                    <h3 class="pub-event-title">
                                        <x-icon name="calendar" class="h-5 w-5" />
                                        {{ $event->type->label() }}
                                    </h3>
                                    <p class="pub-event-date">
                                        {{ $event->starts_at->format('d-m-Y H:i') }} @if ($event->ends_at) &ndash; {{ $event->ends_at->format('H:i') }} @endif
                                    </p>
                                    <p class="pub-event-place">{{ $event->location }}</p>
                                    @if ($event->maps_url)
                                        <a class="pub-event-link pub-link" href="{{ $event->maps_url }}" target="_blank" rel="noopener">
                                            <x-icon name="map-pin" class="h-4 w-4" />
                                            Lihat peta
                                        </a>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            @if ($show('story') && $invitation->loveStories->isNotEmpty())
                <section class="pub-section" data-reveal>
                    <div class="pub-panel">
                        <span class="pub-kicker">Cerita Cinta</span>
                        <h2 class="pub-heading">Perjalanan Kami</h2>

                        <div class="pub-story-list">
                            @foreach ($invitation->loveStories as $story)
                                <article class="pub-story">
                                    <h3 class="pub-story-title">{{ $story->title }}</h3>
                                    @if ($story->happened_at)
                                        <p class="pub-story-date">{{ $story->happened_at->format('d-m-Y') }}</p>
                                    @endif
                                    <p class="pub-story-text">{{ $story->story }}</p>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            @if ($show('gallery') && $galleries->isNotEmpty())
                <section class="pub-section" data-reveal>
                    <div class="pub-panel">
                        <span class="pub-kicker">Galeri</span>
                        <h2 class="pub-heading">Momen Kami</h2>

                        <div class="pub-gallery">
                            @foreach ($galleries as $gallery)
                                @php
                                    $fullUrl = \App\Support\Media::url($gallery->path, 1600);
                                    $midUrl = \App\Support\Media::url($gallery->path, 800);
                                @endphp
                                <a
                                    class="pub-gallery-item"
                                    href="{{ $fullUrl }}"
                                    data-lightbox
                                    data-caption="{{ $gallery->caption }}"
                                    aria-label="Perbesar foto {{ $gallery->caption ?: $loop->iteration }}"
                                >
                                    <img
                                        src="{{ $midUrl }}"
                                        srcset="{{ \App\Support\Media::srcset($gallery->path) }}"
                                        sizes="(min-width: 640px) 33vw, 50vw"
                                        alt="{{ $gallery->caption ?: 'Foto galeri '.$loop->iteration }}"
                                        loading="lazy"
                                        decoding="async"
                                    >
                                </a>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            @if ($show('wallets') && $invitation->digitalWallets->isNotEmpty())
                <section class="pub-section" data-reveal>
                    <div class="pub-panel">
                        <span class="pub-kicker">Dompet Digital</span>
                        <h2 class="pub-heading">Tanda Kasih</h2>
                        <p class="pub-lead">Doa restu Anda adalah hadiah terindah. Jika ingin memberi tanda kasih, Anda dapat mengirimkannya melalui:</p>

                        <div class="pub-wallets">
                            @foreach ($invitation->digitalWallets as $wallet)
                                <article class="pub-wallet">
                                    <div>
                                        <p class="pub-wallet-provider">{{ $wallet->provider }}</p>
                                        <p class="pub-wallet-number">{{ $wallet->account_number }}</p>
                                        <p class="pub-wallet-name">a.n. {{ $wallet->account_name }}</p>
                                    </div>
                                    <button type="button" class="pub-btn pub-btn-sm" data-copy="{{ $wallet->account_number }}">
                                        <x-icon name="copy" class="h-4 w-4" />
                                        <span data-copy-label>Salin nomor</span>
                                    </button>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            @if ($show('rsvp'))
                <section class="pub-section" id="rsvp" data-reveal>
                    <div class="pub-panel">
                        <span class="pub-kicker">RSVP</span>
                        <h2 class="pub-heading">Konfirmasi Kehadiran</h2>
                        <p class="pub-lead">Bantu kami menyiapkan tempat terbaik dengan mengonfirmasi kehadiran Anda.</p>

                        <form method="POST" action="{{ route('invitations.rsvp.store', $invitation->slug) }}" class="pub-form" data-rsvp-form>
                            @csrf
                            <input type="hidden" name="guest_token" value="{{ $guest?->token }}">
                            <div class="pub-hp" aria-hidden="true">
                                <label for="rsvp_website">Website</label>
                                <input id="rsvp_website" name="website" type="text" tabindex="-1" autocomplete="off">
                            </div>

                            @if (! $guest)
                                <div class="pub-field">
                                    <label for="rsvp_name">Nama</label>
                                    <input id="rsvp_name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" autocomplete="name">
                                </div>
                            @else
                                <p class="pub-name-echo">Nama: {{ $guest->name }}</p>
                            @endif

                            <div class="pub-field">
                                <label for="rsvp_phone">Nomor WhatsApp (opsional)</label>
                                <input id="rsvp_phone" name="phone" type="text" value="{{ old('phone') }}" maxlength="32" inputmode="tel" autocomplete="tel">
                            </div>

                            <div class="pub-field">
                                <label for="rsvp_attendance">Kehadiran</label>
                                <select id="rsvp_attendance" name="attendance" required>
                                    @foreach (\App\Enums\AttendanceStatus::cases() as $attendanceOption)
                                        <option value="{{ $attendanceOption->value }}" @selected(old('attendance') === $attendanceOption->value)>{{ $attendanceOption->label() }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="pub-field">
                                <label for="rsvp_guest_count">Jumlah orang (jika hadir)</label>
                                <input id="rsvp_guest_count" name="guest_count" type="number" min="1" max="10" value="{{ old('guest_count', 1) }}" inputmode="numeric">
                            </div>

                            <div class="pub-field">
                                <label for="rsvp_captcha">Berapa {{ $captchaQuestion }}</label>
                                <input id="rsvp_captcha" name="captcha_answer" type="number" required inputmode="numeric" autocomplete="off">
                            </div>

                            <button type="submit" class="pub-btn pub-btn-block pub-btn-block-mobile">Kirim konfirmasi</button>
                        </form>
                    </div>
                </section>
            @endif

            @if ($show('wishes'))
                <section class="pub-section" id="ucapan" data-reveal>
                    <div class="pub-panel">
                        <span class="pub-kicker">Ucapan</span>
                        <h2 class="pub-heading">Ucapan &amp; Doa</h2>
                        <p class="pub-lead">Titipkan doa dan ucapan terbaik Anda untuk kedua mempelai.</p>

                        <form method="POST" action="{{ route('invitations.wishes.store', $invitation->slug) }}" class="pub-form">
                            @csrf
                            <input type="hidden" name="guest_token" value="{{ $guest?->token }}">
                            <div class="pub-hp" aria-hidden="true">
                                <label for="wish_website">Website</label>
                                <input id="wish_website" name="website" type="text" tabindex="-1" autocomplete="off">
                            </div>

                            @if (! $guest)
                                <div class="pub-field">
                                    <label for="wish_name">Nama</label>
                                    <input id="wish_name" name="name" type="text" value="{{ old('name') }}" required maxlength="100" autocomplete="name">
                                </div>
                            @else
                                <p class="pub-name-echo">Nama: {{ $guest->name }}</p>
                            @endif

                            <div class="pub-field">
                                <label for="wish_message">Ucapan</label>
                                <textarea id="wish_message" name="message" required maxlength="500">{{ old('message') }}</textarea>
                            </div>

                            <div class="pub-field">
                                <label for="wish_captcha">Berapa {{ $captchaQuestion }}</label>
                                <input id="wish_captcha" name="captcha_answer" type="number" required inputmode="numeric" autocomplete="off">
                            </div>

                            <button type="submit" class="pub-btn pub-btn-block pub-btn-block-mobile">Kirim ucapan</button>
                        </form>

                        <ul class="pub-wishes">
                            @forelse ($wishes as $wish)
                                <li class="pub-wish"><strong>{{ $wish->name }}</strong>: {{ $wish->message }}</li>
                            @empty
                                <li class="pub-wish-empty">Belum ada ucapan.</li>
                            @endforelse
                        </ul>
                    </div>
                </section>
            @endif

            @if ($visitorNumber)
                <div class="pub-visitor-wrap">
                    <p class="pub-visitor" data-visitor-number="{{ $visitorNumber }}">Anda pengunjung ke-{{ $visitorNumber }} &middot; Total kunjungan: {{ $visitorCount }}</p>
                </div>
            @endif

            <p class="pub-foot">
                Dibuat dengan <a class="pub-link" href="{{ route('home') }}">Aerondangan</a>
            </p>
        </div>

        @if ($hasMusic)
            <button type="button" class="pub-music" data-music-toggle aria-pressed="false" aria-label="Putar atau jeda musik">
                <x-icon name="music" class="h-5 w-5" />
                <span data-music-label>Putar musik</span>
            </button>

            @if ($youtubeId)
                <iframe
                    data-music-frame
                    data-src="https://www.youtube.com/embed/{{ $youtubeId }}?enablejsapi=1&playsinline=1&rel=0&loop=1&playlist={{ $youtubeId }}&origin={{ urlencode(rtrim(url('/'), '/')) }}"
                    title="Musik latar"
                    allow="autoplay; encrypted-media"
                    aria-hidden="true"
                    tabindex="-1"
                    style="position:fixed;width:1px;height:1px;bottom:0;right:0;opacity:0;pointer-events:none;border:0"
                ></iframe>
            @else
                <audio data-music-audio src="{{ $musicUrl }}" loop preload="none"></audio>
            @endif
        @endif
    </div>
@endsection
