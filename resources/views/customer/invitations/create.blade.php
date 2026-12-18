@extends('layouts.app')

@section('title', 'Buat Undangan')
@section('window_title', 'Buat Undangan')
@section('window_icon', 'plus')

@section('content')
    <h1>Buat Undangan</h1>

    <p>1 undangan memakai 1 kuota. Kuota tersisa: {{ auth()->user()->quota }}. Masa tayang 4 bulan sejak dibuat.</p>

    <section class="aero-panel">
        <h2>Data undangan</h2>
        <form method="POST" action="{{ route('customer.invitations.store') }}">
            @csrf

            <label for="template_id">Template</label>
            <select id="template_id" name="template_id" required>
                @foreach ($templates as $template)
                    <option value="{{ $template->id }}" @selected((int) old('template_id') === $template->id)>
                        {{ $template->name }} ({{ $template->catalog?->name }})
                    </option>
                @endforeach
            </select>

            @include('invitations._couple_fields')

            <button type="submit" @disabled(auth()->user()->quota < 1)>Simpan dan buat undangan</button>
        </form>
    </section>

    @if (auth()->user()->quota < 1)
        <div class="notice-strip" role="status">
            <x-icon name="alert" class="h-5 w-5" />
            <span>Kuota tidak mencukupi. <a href="{{ route('customer.quota.index') }}">Ajukan permintaan kuota</a> terlebih dahulu.</span>
        </div>
    @endif

    <p>
        <a href="{{ route('customer.invitations.index') }}" class="btn btn-win btn-sm">Kembali</a>
    </p>
@endsection
