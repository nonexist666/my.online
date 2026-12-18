@extends('layouts.app')

@section('title', 'Ubah Katalog')
@section('window_title', 'Ubah Katalog')
@section('window_icon', 'catalog')

@section('content')
    @include('admin.catalogs._form')
@endsection
