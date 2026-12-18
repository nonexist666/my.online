@extends('layouts.app')

@section('title', 'Ubah Undangan')
@section('window_title', 'Ubah Undangan — '.$invitation->coupleLabel())
@section('window_icon', 'pencil')

@php
    $eventsByType = $invitation->events->keyBy(fn ($event) => $event->type->value);
    $storyRows = $invitation->loveStories->map(fn ($story) => [
        'title' => $story->title,
        'story' => $story->story,
        'happened_at' => $story->happened_at?->toDateString(),
    ])->push(['title' => '', 'story' => '', 'happened_at' => ''])->all();
    $walletRows = $invitation->digitalWallets->map(fn ($wallet) => [
        'provider' => $wallet->provider,
        'account_number' => $wallet->account_number,
        'account_name' => $wallet->account_name,
    ])->push(['provider' => '', 'account_number' => '', 'account_name' => ''])->all();
    $tabs = [
        'umum' => ['label' => 'Umum', 'icon' => 'settings'],
        'mempelai' => ['label' => 'Mempelai', 'icon' => 'heart'],
        'acara' => ['label' => 'Acara', 'icon' => 'calendar'],
        'cerita' => ['label' => 'Cerita', 'icon' => 'wishes'],
        'galeri' => ['label' => 'Galeri', 'icon' => 'template'],
        'dompet' => ['label' => 'Dompet', 'icon' => 'quota'],
        'musik' => ['label' => 'Musik', 'icon' => 'music'],
    ];
@endphp

@section('shortcuts')
    <a href="{{ route('customer.invitations.show', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="invitation" class="h-9 w-9" /></span>
        Detail
    </a>
    <a href="{{ route('guests.index', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="guests" class="h-9 w-9" /></span>
        Tamu
    </a>
    <a href="{{ route('invitations.wishes.index', $invitation) }}" class="desktop-shortcut">
        <span class="desktop-shortcut-icon"><x-icon name="wishes" class="h-9 w-9" /></span>
        Ucapan
    </a>
@endsection

@section('content')
    <h1>Ubah Undangan {{ $invitation->coupleLabel() }}</h1>
    <p>Slug permanen: <code>{{ $invitation->slug }}</code> (tidak dapat diubah)</p>

    <div data-tabs>
        <div class="tabs" role="tablist" aria-label="Bagian undangan">
            @foreach ($tabs as $key => $tab)
                <button
                    type="button"
                    role="tab"
                    id="tab-btn-{{ $key }}"
                    class="tab-btn"
                    data-tab-target="{{ $key }}"
                    aria-controls="tab-{{ $key }}"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                >
                    <x-icon :name="$tab['icon']" class="h-4 w-4" />
                    {{ $tab['label'] }}
                </button>
            @endforeach
        </div>

        {{-- Umum --}}
        <section class="tab-panel" id="tab-umum" data-tab-panel="umum" role="tabpanel" aria-labelledby="tab-btn-umum">
            <h2>Data utama</h2>
            <form id="invitation-main-form" method="POST" enctype="multipart/form-data" action="{{ route('invitations.update', $invitation) }}">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="span-2">
                        <label for="template_id">Template</label>
                        <select id="template_id" name="template_id" required>
                            @foreach ($templates as $template)
                                <option value="{{ $template->id }}" @selected((int) old('template_id', $invitation->template_id) === $template->id)>{{ $template->name }} ({{ $template->catalog?->name }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="thumbnail">Foto thumbnail (wajib untuk terbit, jpg/png/webp, maks 2 MB)</label>
                        <input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp">
                        @if ($invitation->thumbnail)
                            <div class="media-preview-grid">
                                <span class="media-preview-card">
                                    <img src="{{ \App\Support\Media::url($invitation->thumbnail, 400) }}" alt="Thumbnail" width="120" height="120">
                                    Thumbnail
                                </span>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="cover_photo">Foto sampul (opsional, jpg/png/webp, maks 2 MB)</label>
                        <input id="cover_photo" name="cover_photo" type="file" accept=".jpg,.jpeg,.png,.webp">
                        @if ($invitation->cover_photo)
                            <div class="media-preview-grid">
                                <span class="media-preview-card">
                                    <img src="{{ \App\Support\Media::url($invitation->cover_photo, 400) }}" alt="Sampul" width="120" height="120">
                                    Sampul
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                <button type="submit">Simpan data utama</button>
            </form>
        </section>

        {{-- Mempelai --}}
        <section class="tab-panel" id="tab-mempelai" data-tab-panel="mempelai" role="tabpanel" aria-labelledby="tab-btn-mempelai">
            <h2>Mempelai</h2>
            <p>Data mempelai disimpan bersama data utama undangan.</p>
            @include('invitations._couple_fields', ['coupleSource' => $invitation, 'formId' => 'invitation-main-form'])
            <button type="submit" form="invitation-main-form">Simpan data utama</button>
        </section>

        {{-- Acara --}}
        <section class="tab-panel" id="tab-acara" data-tab-panel="acara" role="tabpanel" aria-labelledby="tab-btn-acara">
            <h2>Acara</h2>
            <form method="POST" action="{{ route('invitations.events.update', $invitation) }}">
                @csrf
                @method('PUT')

                @foreach (\App\Enums\InvitationEventType::cases() as $type)
                    @php($event = $eventsByType->get($type->value))
                    <fieldset>
                        <legend>{{ $type->label() }}</legend>
                        <div class="form-grid">
                            <div>
                                <label for="{{ $type->value }}_starts_at">Mulai</label>
                                <input id="{{ $type->value }}_starts_at" name="events[{{ $type->value }}][starts_at]" type="datetime-local" value="{{ old('events.'.$type->value.'.starts_at', $event?->starts_at?->format('Y-m-d\TH:i')) }}" required>
                            </div>
                            <div>
                                <label for="{{ $type->value }}_ends_at">Selesai (opsional)</label>
                                <input id="{{ $type->value }}_ends_at" name="events[{{ $type->value }}][ends_at]" type="datetime-local" value="{{ old('events.'.$type->value.'.ends_at', $event?->ends_at?->format('Y-m-d\TH:i')) }}">
                            </div>
                            <div class="span-2">
                                <label for="{{ $type->value }}_location">Lokasi</label>
                                <input id="{{ $type->value }}_location" name="events[{{ $type->value }}][location]" type="text" value="{{ old('events.'.$type->value.'.location', $event?->location) }}" required maxlength="255">
                            </div>
                            <div class="span-2">
                                <label for="{{ $type->value }}_maps_url">Link Google Maps (opsional)</label>
                                <input id="{{ $type->value }}_maps_url" name="events[{{ $type->value }}][maps_url]" type="url" value="{{ old('events.'.$type->value.'.maps_url', $event?->maps_url) }}">
                            </div>
                        </div>
                    </fieldset>
                @endforeach

                <p>Tanggal acara tidak boleh lebih dari 4 bulan dari sekarang.</p>
                <button type="submit">Simpan acara</button>
            </form>
        </section>

        {{-- Cerita --}}
        <section class="tab-panel" id="tab-cerita" data-tab-panel="cerita" role="tabpanel" aria-labelledby="tab-btn-cerita">
            <h2>Cerita cinta</h2>
            <form method="POST" action="{{ route('invitations.stories.update', $invitation) }}">
                @csrf
                @method('PUT')

                @foreach (old('stories', $storyRows) as $index => $story)
                    <fieldset>
                        <legend>Cerita {{ $index + 1 }}</legend>
                        <div class="form-grid">
                            <div>
                                <label for="story_title_{{ $index }}">Judul</label>
                                <input id="story_title_{{ $index }}" name="stories[{{ $index }}][title]" type="text" value="{{ $story['title'] ?? '' }}" maxlength="150">
                            </div>
                            <div>
                                <label for="story_date_{{ $index }}">Tanggal (opsional)</label>
                                <input id="story_date_{{ $index }}" name="stories[{{ $index }}][happened_at]" type="date" value="{{ $story['happened_at'] ?? '' }}">
                            </div>
                            <div class="span-2">
                                <label for="story_text_{{ $index }}">Cerita</label>
                                <textarea id="story_text_{{ $index }}" name="stories[{{ $index }}][story]" maxlength="2000">{{ $story['story'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </fieldset>
                @endforeach

                <p>Baris yang judul dan ceritanya kosong akan diabaikan.</p>
                <button type="submit">Simpan cerita cinta</button>
            </form>
        </section>

        {{-- Galeri --}}
        <section class="tab-panel" id="tab-galeri" data-tab-panel="galeri" role="tabpanel" aria-labelledby="tab-btn-galeri">
            <h2>Galeri ({{ $invitation->galleries->count() }} / 10)</h2>
            <form method="POST" enctype="multipart/form-data" action="{{ route('invitations.gallery.store', $invitation) }}">
                @csrf
                <div class="form-grid">
                    <div>
                        <label for="photo">Foto (jpg/png/webp, maks 2 MB)</label>
                        <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp" required>
                    </div>
                    <div>
                        <label for="caption">Keterangan (opsional)</label>
                        <input id="caption" name="caption" type="text" maxlength="150">
                    </div>
                </div>

                <button type="submit" @disabled($invitation->galleries->count() >= 10)>Tambah foto</button>
            </form>

            @if ($invitation->galleries->isNotEmpty())
                <div class="gallery-edit-grid">
                    @foreach ($invitation->galleries as $gallery)
                        <div class="gallery-edit-item">
                            <img src="{{ \App\Support\Media::url($gallery->path, 400) }}" alt="{{ $gallery->caption }}" loading="lazy">
                            @if ($gallery->caption)
                                <span class="gallery-edit-caption">{{ $gallery->caption }}</span>
                            @endif
                            <form method="POST" action="{{ route('invitations.gallery.destroy', [$invitation, $gallery]) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-red btn-sm">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Dompet --}}
        <section class="tab-panel" id="tab-dompet" data-tab-panel="dompet" role="tabpanel" aria-labelledby="tab-btn-dompet">
            <h2>Dompet digital</h2>
            <form method="POST" action="{{ route('invitations.wallets.update', $invitation) }}">
                @csrf
                @method('PUT')

                @foreach (old('wallets', $walletRows) as $index => $wallet)
                    <fieldset>
                        <legend>Dompet {{ $index + 1 }}</legend>
                        <div class="form-grid">
                            <div>
                                <label for="wallet_provider_{{ $index }}">Provider (mis. BCA, GoPay)</label>
                                <input id="wallet_provider_{{ $index }}" name="wallets[{{ $index }}][provider]" type="text" value="{{ $wallet['provider'] ?? '' }}" maxlength="50">
                            </div>
                            <div>
                                <label for="wallet_number_{{ $index }}">Nomor rekening</label>
                                <input id="wallet_number_{{ $index }}" name="wallets[{{ $index }}][account_number]" type="text" value="{{ $wallet['account_number'] ?? '' }}" maxlength="50">
                            </div>
                            <div class="span-2">
                                <label for="wallet_name_{{ $index }}">Atas nama</label>
                                <input id="wallet_name_{{ $index }}" name="wallets[{{ $index }}][account_name]" type="text" value="{{ $wallet['account_name'] ?? '' }}" maxlength="100">
                            </div>
                        </div>
                    </fieldset>
                @endforeach

                <p>Baris yang tidak lengkap akan diabaikan.</p>
                <button type="submit">Simpan dompet digital</button>
            </form>
        </section>

        {{-- Musik --}}
        <section class="tab-panel" id="tab-musik" data-tab-panel="musik" role="tabpanel" aria-labelledby="tab-btn-musik">
            <h2>Musik</h2>
            <div class="form-grid">
                <div class="span-2">
                    <label for="music_url">Link YouTube musik (opsional)</label>
                    <input id="music_url" name="music_url" type="url" value="{{ old('music_url', $invitation->music_url) }}" maxlength="255" form="invitation-main-form" placeholder="https://www.youtube.com/watch?v=...">
                </div>
            </div>
            <p>Musik akan diputar saat tamu menekan tombol "Buka Undangan".</p>
            <button type="submit" form="invitation-main-form">Simpan data utama</button>
        </section>
    </div>

    <div class="editor-back">
        <a href="{{ route('customer.invitations.show', $invitation) }}" class="btn btn-win btn-sm">
            <x-icon name="external" class="h-4 w-4" />
            Kembali ke detail
        </a>
    </div>
@endsection
