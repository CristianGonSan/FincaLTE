@extends('adminlte::page')

@section('plugins.Select2', true)

@section('content')
    <livewire:Admin.Roles.RoleEdit :roleId="$roleId" />
@endsection
