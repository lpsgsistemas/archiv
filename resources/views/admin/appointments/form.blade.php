@extends('admin-setup::layout')

@section('bread.content')
<li class="breadcrumb-item"><a href="{{ route('admin_setup.dashboard.index') }}">Dashboard</a></li>
<li class="breadcrumb-item active"><a href="{{ route('admin.appointments.index') }}">Agendamentos</a></li>
<li class="breadcrumb-item font-weight-normal">{{ isset($id) ? 'Editar' : 'Criar' }}</li>
@endsection

@section('title.content')
<b> {{ isset($id) ? 'Editar' : 'Novo' }} Agendamento</b>
@endsection

@section('content')
    @livewire('admin.component.appointment.form', isset($id) ? ['id' => $id] : '' )
@endsection

@push('css')
    <link rel="stylesheet" href="{{asset('css/admin/app-custom.css')}}">
@endpush
