@extends('layouts.app')

@section('title', 'Tambah Katalog')
@section('window_title', 'Tambah Katalog')
@section('window_icon', 'catalog')

@section('content')
    @include('admin.catalogs._form')
@endsection
