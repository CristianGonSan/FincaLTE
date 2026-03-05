@extends('adminlte::page')

@section('plugins.SweetAlert2', true)

@section('content_header')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Mi Cuenta</li>
        </ol>
    </nav>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div>
                            <p class="font-semibold text-lg mb-0">{{ $user->name }}</p>
                            <p class="text-muted mb-0">{{ $user->email }}</p>
                        </div>
                    </div>
                    <hr>
                    <div>
                        <p class="mb-1 font-medium">Roles asignados:</p>
                        @forelse ($user->getRoleNames() as $role)
                            <span class="badge bg-primary mr-1">{{ $role }}</span>
                        @empty
                            <span class="text-muted">No tiene roles asignados.</span>
                        @endforelse
                    </div>
                </div>
            </div>

            <livewire:Account.ChangePassword />

            <livewire:Account.ShowSessions />
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Creado:</span>
                        <span>{{ $user->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Actualizado:</span>
                        <span>{{ $user->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
