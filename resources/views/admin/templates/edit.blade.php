@extends('layouts.app')

@section('title', 'Ubah Template')
@section('window_title', 'Ubah Template — '.$template->name)
@section('window_icon', 'template')

@section('content')
    <h1>Ubah Template</h1>

    @include('admin.templates._form')
@endsection
