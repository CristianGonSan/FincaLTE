@extends('adminlte::page')

@section('plugins.Select2', true)

@section('content')
    <livewire:Admin.Users.UserCreate />
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('#show_passwords').on('change', function() {
                const type = this.checked ? 'text' : 'password';
                $('.show-p').attr('type', type);
            });
        });
    </script>
@endpush
