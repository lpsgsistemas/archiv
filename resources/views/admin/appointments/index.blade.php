@extends('admin-setup::layout')

@section('bread.content')
<li class="breadcrumb-item"><a href="{{ route('admin_setup.dashboard.index') }}">Dashboard</a></li>
<li class="breadcrumb-item font-weight-normal">Agendamentos</li>
@endsection

@section('title.content')
<b>Agendamentos</b>
@endsection

@section('content')
    @livewire('admin.component.appointment.index')
@endsection

@push('css')
    <link rel="stylesheet" href="{{asset('css/admin/app-custom.css')}}">
@endpush
