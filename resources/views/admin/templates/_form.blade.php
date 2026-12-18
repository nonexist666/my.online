@php
    $config = $template->config ?? \App\Support\TemplateConfig::defaults();
    $palette = old('config.palette', $config['palette']);
    $font = old('config.font', $config['font']);
    $glass = old('config.glass', $config['glass']);
    $visibleOld = old('config.visible_sections', collect($config['sections'] ?? [])->where('visible', true)->pluck('key')->all());
    $sectionLabels = \App\Support\TemplateConfig::sectionLabels();
    $fontLabels = \App\Support\TemplateConfig::fontLabels();
    $fontCss = [
        'helvetica' => 'Arial, Helvetica, sans-serif',
        'segoe' => "'Segoe UI', Tahoma, sans-serif",
        'grotesk' => "'Space Grotesk', 'Segoe UI', sans-serif",
        'pixel' => "'Pixelify Sans', monospace",
        'serif' => "'Playfair Display', Georgia, serif",
    ];
@endphp

<form method="POST" enctype="multipart/form-data" action="{{ $template->exists ? route('admin.templates.update', $template) : route('admin.templates.store') }}" class="template-form" data-template-form>
    @csrf
    @if ($template->exists)
        @method('PUT')
    @endif

    <div class="template-layout">
        <div class="template-fields">
            <section class="aero-panel">
                <h2>Informasi template</h2>
                <div class="form-grid">
                    <div class="span-2">
                        <label for="catalog_id">Katalog</label>
                        <select id="catalog_id" name="catalog_id" required>
                            @foreach ($catalogs as $catalog)
                                <option value="{{ $catalog->id }}" @selected((int) old('catalog_id', $template->catalog_id) === $catalog->id)>{{ $catalog->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="span-2">
                        <label for="name">Nama template</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $template->name) }}" required maxlength="100">
                    </div>
                    <div class="span-2">
                        <label for="description">Deskripsi</label>
                        <textarea id="description" name="description" rows="3" maxlength="1000">{{ old('description', $template->description) }}</textarea>
                    </div>
                    <div class="span-2">
                        <label for="thumbnail">Thumbnail (jpg/png/webp, maks 2 MB)</label>
                        <input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp">
                        @if ($template->thumbnail)
                            <div class="media-preview-grid">
                                <span class="media-preview-card">
                                    <img src="{{ \App\Support\Media::url($template->thumbnail, 400) }}" alt="Thumbnail saat ini" width="120" height="120">
                                    Thumbnail saat ini
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            <section class="aero-panel">
                <h2>Desain</h2>
                <fieldset>
                    <legend>Palet warna</legend>
                    <div class="palette-grid">
                        @foreach (['sky' => 'Langit', 'surface' => 'Permukaan', 'accent' => 'Aksen', 'ink' => 'Teks'] as $key => $label)
                            <div class="palette-field">
                                <label for="palette_{{ $key }}">{{ $label }}</label>
                                <div class="palette-input">
                                    <input id="palette_{{ $key }}" name="config[palette][{{ $key }}]" type="color" value="{{ $palette[$key] ?? '#000000' }}" required data-tpl-palette="{{ $key }}">
                                    <code data-tpl-palette-label="{{ $key }}">{{ strtoupper($palette[$key] ?? '#000000') }}</code>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </fieldset>

                <div class="form-grid">
                    <div>
                        <label for="font">Font</label>
                        <select id="font" name="config[font]" required data-tpl-font>
                            @foreach ($fontLabels as $value => $label)
                                <option value="{{ $value }}" @selected($font === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="glass">Intensitas kaca (0 sampai 1)</label>
                        <div class="glass-control">
                            <input id="glass" name="config[glass]" type="number" min="0" max="1" step="0.05" value="{{ $glass }}" required data-tpl-glass>
                            <input type="range" min="0" max="1" step="0.05" value="{{ $glass }}" aria-label="Geser intensitas kaca" data-tpl-glass-range>
                        </div>
                    </div>
                </div>

                <fieldset>
                    <legend>Bagian yang ditampilkan</legend>
                    <div class="section-toggle-grid">
                        @foreach ($sectionLabels as $key => $label)
                            <label for="section_{{ $key }}" class="section-toggle">
                                <input id="section_{{ $key }}" name="config[visible_sections][]" type="checkbox" value="{{ $key }}" @checked(in_array($key, $visibleOld, true))>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>

                <div class="checkbox-row">
                    <label for="is_active">
                        <input id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $template->is_active))>
                        Aktif
                    </label>
                </div>
            </section>

            <div class="editor-back">
                <button type="submit" class="btn btn-lime">Simpan</button>
                <a href="{{ route('admin.templates.index') }}" class="btn btn-win">Kembali</a>
            </div>
        </div>

        <aside class="template-preview" aria-label="Pratinjau desain">
            <p class="template-preview-label">Pratinjau langsung</p>
            <div
                class="tpl-preview-card"
                data-tpl-preview
                style="--pv-sky: {{ $palette['sky'] ?? '#5cc8ff' }}; --pv-surface: #ffffff; --pv-accent: {{ $palette['accent'] ?? '#ffd23c' }}; --pv-ink: {{ $palette['ink'] ?? '#0b0d12' }}; --pv-glass: {{ $glass }}; --pv-font: {{ $fontCss[$font] ?? $fontCss['helvetica'] }};"
            >
                <div class="tpl-preview-sky">
                    <span class="tpl-preview-sun"></span>
                    <span class="tpl-preview-cloud"></span>
                    <span class="tpl-preview-cloud tpl-preview-cloud--2"></span>
                </div>
                <div class="tpl-preview-panel">
                    <span class="tpl-preview-kicker">Undangan Pernikahan</span>
                    <strong class="tpl-preview-names">Raka &amp; Sinta</strong>
                    <span class="tpl-preview-date">Sabtu, 12 Desember 2026</span>
                    <span class="tpl-preview-btn">Buka Undangan</span>
                </div>
            </div>
            <p class="template-preview-note">Perubahan warna, font, dan intensitas kaca langsung terlihat di kartu ini.</p>
        </aside>
    </div>
</form>
