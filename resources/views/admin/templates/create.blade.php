@extends('layouts.app')

@section('title', 'Tambah Template')
@section('window_title', 'Tambah Template')
@section('window_icon', 'template')

@section('content')
    <h1>Tambah Template</h1>

    @include('admin.templates._form')
@endsection
