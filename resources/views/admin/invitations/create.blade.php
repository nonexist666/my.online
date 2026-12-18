@extends('layouts.app')

@section('title', 'Buat Undangan Customer')
@section('window_title', 'Buat Undangan Customer')
@section('window_icon', 'invitation')

@section('content')
    <h1>Buat Undangan untuk Customer</h1>

    <div class="notice-strip" role="note">
        <x-icon name="alert" class="h-5 w-5" />
        <span>Undangan yang dibuat admin tidak memotong kuota customer. Customer wajib sudah punya akun.</span>
    </div>

    <section class="aero-panel">
        <h2>Data undangan</h2>
        <form method="POST" action="{{ route('admin.invitations.store') }}">
            @csrf

            <div class="form-grid">
                <div class="span-2">
                    <label for="user_id">Customer</label>
                    <select id="user_id" name="user_id" required>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" @selected((int) old('user_id') === $customer->id)>
                                {{ $customer->name }} ({{ $customer->email }}) &mdash; kuota {{ $customer->quota }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="span-2">
                    <label for="template_id">Template</label>
                    <select id="template_id" name="template_id" required>
                        @foreach ($templates as $template)
                            <option value="{{ $template->id }}" @selected((int) old('template_id') === $template->id)>
                                {{ $template->name }} ({{ $template->catalog?->name }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            @include('invitations._couple_fields')

            <button type="submit">Buat undangan</button>
        </form>
    </section>

    <p><a href="{{ route('admin.invitations.index') }}" class="btn btn-win btn-sm">Kembali</a></p>
@endsection
