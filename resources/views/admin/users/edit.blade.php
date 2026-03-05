@extends('adminlte::page')

@section('plugins.Select2', true)

@section('content')
    <livewire:Admin.Users.UserEdit :userId="$userId" />
@endsection
