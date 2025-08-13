@extends('admin-setup::layout')

@section('bread.content')
<li class="breadcrumb-item"><a href="{{ route('admin_setup.dashboard.index') }}">Dashboard</a></li>
<li class="breadcrumb-item font-weight-normal">Clientes</li>
@endsection

@section('title.content')
<b>Clientes</b>
@endsection

@section('content')
    @livewire('admin.component.client.index')
@endsection
