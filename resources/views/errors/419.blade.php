@extends('errors.layout')
@section('code', '419')
@section('color', '#f0ad4e')
@section('title', 'Page expired')
@section('message_om', 'Yeroon fuula kanaa darbeera. Fuula haaromsaatii (refresh) irra deebi\'aa yaalaa.')
@section('message_en', 'This page was open too long. Refresh the page and try again - nothing was saved.')
@section('extra')
    <a href="{{ url()->previous() }}" class="btn btn-light">&#8635; Refresh / Haaromsi</a>
@endsection
