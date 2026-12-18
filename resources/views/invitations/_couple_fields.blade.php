@php
    $coupleSource = $coupleSource ?? null;
    $formId = $formId ?? null;
@endphp
<fieldset>
    <legend>Mempelai Pria</legend>
    <div class="form-grid">
        <div>
            <label for="groom_name">Nama lengkap</label>
            <input id="groom_name" name="groom_name" type="text" value="{{ old('groom_name', $coupleSource?->groom_name) }}" required maxlength="100" @if ($formId) form="{{ $formId }}" @endif>
        </div>
        <div>
            <label for="groom_nickname">Nama panggilan</label>
            <input id="groom_nickname" name="groom_nickname" type="text" value="{{ old('groom_nickname', $coupleSource?->groom_nickname) }}" required maxlength="50" @if ($formId) form="{{ $formId }}" @endif>
        </div>
        <div class="span-2">
            <label for="groom_parents">Nama orang tua</label>
            <input id="groom_parents" name="groom_parents" type="text" value="{{ old('groom_parents', $coupleSource?->groom_parents) }}" required maxlength="150" @if ($formId) form="{{ $formId }}" @endif>
        </div>
    </div>
</fieldset>

<fieldset>
    <legend>Mempelai Wanita</legend>
    <div class="form-grid">
        <div>
            <label for="bride_name">Nama lengkap</label>
            <input id="bride_name" name="bride_name" type="text" value="{{ old('bride_name', $coupleSource?->bride_name) }}" required maxlength="100" @if ($formId) form="{{ $formId }}" @endif>
        </div>
        <div>
            <label for="bride_nickname">Nama panggilan</label>
            <input id="bride_nickname" name="bride_nickname" type="text" value="{{ old('bride_nickname', $coupleSource?->bride_nickname) }}" required maxlength="50" @if ($formId) form="{{ $formId }}" @endif>
        </div>
        <div class="span-2">
            <label for="bride_parents">Nama orang tua</label>
            <input id="bride_parents" name="bride_parents" type="text" value="{{ old('bride_parents', $coupleSource?->bride_parents) }}" required maxlength="150" @if ($formId) form="{{ $formId }}" @endif>
        </div>
    </div>
</fieldset>
