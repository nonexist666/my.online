@extends('layouts.public')

@section('title', 'Undangan Digital Pernikahan')

@section('content')
    <div class="landing">
        <header class="landing-header">
            <a href="{{ route('home') }}" class="landing-brand">
                <x-icon name="invitation" class="h-7 w-7" />
                <span>Aerondangan</span>
            </a>

            <nav class="landing-nav" aria-label="Navigasi halaman">
                <a href="#fitur">Fitur</a>
                <a href="#katalog">Katalog</a>
                <a href="#cara-kerja">Cara kerja</a>
            </nav>

            <div class="landing-header-actions">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="btn btn-chrome btn-sm">
                        <x-icon name="dashboard" class="h-4 w-4" />
                        Dasbor
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-ink btn-sm">Daftar</a>
                @endauth
            </div>
        </header>

        <div class="landing-marquee" aria-hidden="true">
            <div class="landing-marquee-track">
                <span>Undangan digital</span><span>&#10022;</span>
                <span>RSVP tamu</span><span>&#10022;</span>
                <span>Ucapan &amp; doa</span><span>&#10022;</span>
                <span>Rekap XLSX &amp; PDF</span><span>&#10022;</span>
                <span>Impor tamu CSV</span><span>&#10022;</span>
                <span>Undangan digital</span><span>&#10022;</span>
                <span>RSVP tamu</span><span>&#10022;</span>
                <span>Ucapan &amp; doa</span><span>&#10022;</span>
                <span>Rekap XLSX &amp; PDF</span><span>&#10022;</span>
                <span>Impor tamu CSV</span><span>&#10022;</span>
            </div>
        </div>

        <section class="landing-hero" aria-labelledby="hero-title">
            <div>
                <span class="landing-eyebrow">
                    <x-icon name="heart" class="h-4 w-4" />
                    Undangan pernikahan digital
                </span>

                <h1 id="hero-title" class="landing-title headline">
                    Satu link,<br>
                    <span class="ticket-mark">satu undangan</span><br>
                    untuk hari besarmu.
                </h1>

                <p class="landing-lead">
                    Buat undangan pernikahan digital bergaya Frutiger Aero, sebar linknya lewat WhatsApp,
                    lalu kumpulkan konfirmasi kehadiran dan ucapan tamu di satu dasbor.
                </p>

                <div class="landing-actions">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="btn btn-ink btn-lg">
                            <x-icon name="dashboard" class="h-5 w-5" />
                            Buka dasbor
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-ink btn-lg">
                            <x-icon name="invitation" class="h-5 w-5" />
                            Buat undangan sekarang
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-chrome btn-lg">
                            <x-icon name="key" class="h-5 w-5" />
                            Masuk
                        </a>
                    @endauth
                </div>

                <p class="landing-proof">Template bisa diatur &middot; data tamu milikmu &middot; bisa dipakai di ponsel</p>
            </div>

            <div class="landing-collage" aria-hidden="true">
                <svg class="landing-collage-cloud" style="top: 1rem; left: 1rem; width: 5.5rem;" viewBox="0 0 120 46">
                    <rect x="18" y="8" width="34" height="24" rx="12"/>
                    <rect x="38" y="2" width="44" height="30" rx="15"/>
                    <rect x="66" y="12" width="38" height="22" rx="11"/>
                    <rect x="4" y="22" width="110" height="18" rx="9"/>
                </svg>
                <svg class="landing-collage-cloud" style="top: 3rem; right: 4.5rem; width: 4.2rem; opacity: .8;" viewBox="0 0 120 46">
                    <rect x="18" y="8" width="34" height="24" rx="12"/>
                    <rect x="38" y="2" width="44" height="30" rx="15"/>
                    <rect x="66" y="12" width="38" height="22" rx="11"/>
                    <rect x="4" y="22" width="110" height="18" rx="9"/>
                </svg>

                <div class="landing-starburst y2k-starburst">
                    <span>Y2K<br>EDITION</span>
                </div>

                <div class="landing-collage-card">
                    <small>Undangan Pernikahan</small>
                    <strong>Raka &amp; Nadia</strong>
                    <span>Sabtu &middot; 12 Desember 2026</span>
                    <div class="pixel-rule" style="margin: .65rem 0;"></div>
                    <span style="font-size: .78rem;">Terbuka untuk tamu undangan</span>
                </div>

                <div class="landing-visitor">Anda pengunjung ke-128</div>
            </div>
        </section>

        <section class="landing-section" id="fitur" aria-labelledby="fitur-title">
            <div class="landing-section-head">
                <h2 id="fitur-title" class="landing-section-title">Semua yang dibutuhkan</h2>
                <span class="badge badge-red">3 jendela utama</span>
            </div>

            <div class="landing-grid-3">
                <article class="win-window landing-window">
                    <div class="win-titlebar">
                        <x-icon name="invitation" class="h-5 w-5" />
                        <p class="win-title">Buat Undangan</p>
                        <div class="win-titlebar-buttons" aria-hidden="true">
                            <span class="win-titlebar-btn"><x-icon name="minimize" class="h-3 w-3" /></span>
                            <span class="win-titlebar-btn win-titlebar-btn--close"><x-icon name="close" class="h-3 w-3" /></span>
                        </div>
                    </div>
                    <div class="win-body">
                        <p>Susun undangan lengkap dengan warna, font, dan bagian yang ingin ditampilkan.</p>
                        <ul>
                            <li><x-icon name="check" class="h-4 w-4" /> Mempelai, acara, cerita cinta</li>
                            <li><x-icon name="check" class="h-4 w-4" /> Galeri foto hingga 10 gambar</li>
                            <li><x-icon name="check" class="h-4 w-4" /> Dompet digital &amp; musik latar</li>
                        </ul>
                    </div>
                </article>

                <article class="win-window landing-window">
                    <div class="win-titlebar">
                        <x-icon name="guests" class="h-5 w-5" />
                        <p class="win-title">Kelola Tamu</p>
                        <div class="win-titlebar-buttons" aria-hidden="true">
                            <span class="win-titlebar-btn"><x-icon name="minimize" class="h-3 w-3" /></span>
                            <span class="win-titlebar-btn win-titlebar-btn--close"><x-icon name="close" class="h-3 w-3" /></span>
                        </div>
                    </div>
                    <div class="win-body">
                        <p>Daftar tamu rapi dengan link personal dan tombol kirim WhatsApp.</p>
                        <ul>
                            <li><x-icon name="check" class="h-4 w-4" /> Tambah satu per satu atau impor CSV</li>
                            <li><x-icon name="check" class="h-4 w-4" /> Link kelola tamu tanpa login</li>
                            <li><x-icon name="check" class="h-4 w-4" /> Pantau status kirim WhatsApp</li>
                        </ul>
                    </div>
                </article>

                <article class="win-window landing-window">
                    <div class="win-titlebar">
                        <x-icon name="wishes" class="h-5 w-5" />
                        <p class="win-title">RSVP &amp; Ucapan</p>
                        <div class="win-titlebar-buttons" aria-hidden="true">
                            <span class="win-titlebar-btn"><x-icon name="minimize" class="h-3 w-3" /></span>
                            <span class="win-titlebar-btn win-titlebar-btn--close"><x-icon name="close" class="h-3 w-3" /></span>
                        </div>
                    </div>
                    <div class="win-body">
                        <p>Tamu konfirmasi kehadiran dan menulis ucapan; kamu moderasi dan ekspor.</p>
                        <ul>
                            <li><x-icon name="check" class="h-4 w-4" /> Moderasi ucapan sebelum tampil</li>
                            <li><x-icon name="check" class="h-4 w-4" /> Rekap jumlah tamu &amp; jiwa</li>
                            <li><x-icon name="check" class="h-4 w-4" /> Ekspor XLSX dan PDF</li>
                        </ul>
                    </div>
                </article>
            </div>
        </section>

        <section class="landing-section" id="katalog" aria-labelledby="katalog-title" style="padding-top: 0;">
            <div class="landing-section-head">
                <h2 id="katalog-title" class="landing-section-title">Lima suasana katalog</h2>
                <span class="badge badge-lime">Aero skins</span>
            </div>

            <div class="catalog-strip">
                <article class="catalog-card">
                    <div class="catalog-swatch" data-catalog="aqua-glass">
                        <div class="catalog-swatch-card">Aqua &amp; Bening</div>
                    </div>
                    <div class="catalog-meta">
                        <strong>Aqua Glass</strong>
                        <span>Gelembung dan kaca bening yang dominan.</span>
                    </div>
                </article>

                <article class="catalog-card">
                    <div class="catalog-swatch" data-catalog="sky">
                        <div class="catalog-swatch-card">Langit Pagi</div>
                    </div>
                    <div class="catalog-meta">
                        <strong>Sky</strong>
                        <span>Awan lembut di langit cerah.</span>
                    </div>
                </article>

                <article class="catalog-card">
                    <div class="catalog-swatch" data-catalog="dandelion">
                        <div class="catalog-swatch-card">Dandelion</div>
                    </div>
                    <div class="catalog-meta">
                        <strong>Dandelion</strong>
                        <span>Rumput hijau dan dandelion tertiup angin.</span>
                    </div>
                </article>

                <article class="catalog-card">
                    <div class="catalog-swatch" data-catalog="coral">
                        <div class="catalog-swatch-card">Karang Biru</div>
                    </div>
                    <div class="catalog-meta">
                        <strong>Coral</strong>
                        <span>Nuansa laut, gelembung air, aksen koral.</span>
                    </div>
                </article>

                <article class="catalog-card">
                    <div class="catalog-swatch" data-catalog="chrome">
                        <div class="catalog-swatch-card">Chrome</div>
                    </div>
                    <div class="catalog-meta">
                        <strong>Chrome</strong>
                        <span>Bevel logam dengan kilau glossy.</span>
                    </div>
                </article>
            </div>
        </section>

        <section class="landing-section" id="cara-kerja" aria-labelledby="cara-title" style="padding-top: 0;">
            <div class="landing-section-head">
                <h2 id="cara-title" class="landing-section-title">Cara kerja</h2>
                <span class="badge badge-sky">4 langkah</span>
            </div>

            <div class="landing-steps">
                <article class="landing-step">
                    <span class="landing-step-num">01</span>
                    <h3>Daftar akun</h3>
                    <p>Buat akun customer untuk mulai membuat undangan.</p>
                </article>
                <article class="landing-step">
                    <span class="landing-step-num">02</span>
                    <h3>Pilih &amp; isi</h3>
                    <p>Pilih template dari katalog, lalu isi data mempelai, acara, cerita, dan galeri.</p>
                </article>
                <article class="landing-step">
                    <span class="landing-step-num">03</span>
                    <h3>Publikasikan</h3>
                    <p>Terbitkan undangan dan dapatkan link permanen <code>u/slug</code>.</p>
                </article>
                <article class="landing-step">
                    <span class="landing-step-num">04</span>
                    <h3>Sebar &amp; pantau</h3>
                    <p>Kirim ke tamu lewat WhatsApp, lihat RSVP, moderasi ucapan, ekspor rekap.</p>
                </article>
            </div>
        </section>

        <section class="landing-cta" aria-labelledby="cta-title">
            <h2 id="cta-title" class="headline">Siap bikin undangan?</h2>
            <p>Daftar dulu, pilih template, lalu isi undanganmu pelan-pelan. Bisa dikerjakan dari ponsel.</p>
            <div class="landing-actions">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.dashboard') }}" class="btn btn-chrome btn-lg">
                        <x-icon name="dashboard" class="h-5 w-5" />
                        Buka dasbor
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-chrome btn-lg">
                        <x-icon name="invitation" class="h-5 w-5" />
                        Daftar sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-lime btn-lg">Masuk</a>
                @endauth
            </div>
        </section>

        <footer class="landing-footer">
            <div class="landing-footer-inner">
                <span>Aerondangan &middot; Undangan digital &middot; 2026</span>
                <span>
                    <a href="#fitur">Fitur</a> &middot;
                    <a href="#katalog">Katalog</a> &middot;
                    <a href="{{ route('login') }}">Masuk</a>
                </span>
            </div>
        </footer>
    </div>
@endsection
