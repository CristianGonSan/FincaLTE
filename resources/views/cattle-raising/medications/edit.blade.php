@extends('adminlte::page')

@section('content')
    <livewire:CattleRaising.Medications.MedicationEdit :medicationId="$medicationId" />
@endsection
