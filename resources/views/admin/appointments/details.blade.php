@extends('admin-setup::layout')

@section('bread.content')
<li class="breadcrumb-item"><a href="{{ route('admin_setup.dashboard.index') }}">Dashboard</a></li>
<li class="breadcrumb-item active"><a href="{{ route('admin.appointments.index') }}">Agendamentos</a></li>
<li class="breadcrumb-item font-weight-normal">Detalhes</li>
@endsection

@section('title.content')
<b> Detalhes do Agendamento</b>
@endsection

@section('content')
<div>
    <div class="row ">
        {{-- DETALHES DE AGENDAMENTO --}}
        <div class="col-12 col-md-6 p-4 text-center align-self-center">
            <p class="mb-3">
                <i class="far fa-calendar-alt fa-4x"></i>
            </p>
            <h1 class="mb-1">
                <strong>Agendamento</strong>
            </h1>
            <h2 class="h4 d-flex align-items-center justify-content-center">
                <span class="circle-status rounded-circle mr-2
                {{ $result->payment_status == 'pending' ? 'bg-warning' : '' }}
                {{ $result->payment_status == 'active' ? 'bg-info' : '' }}
                {{ $result->payment_status == 'paid' ? 'bg-success' : '' }}
                {{ $result->payment_status == 'canceled' ? 'bg-danger' : '' }}
                {{ $result->payment_status == 'failed' ? 'bg-danger' : '' }}">
                </span>
                {{ config('pagarme')['status'][$result->payment_status] ?? $result->payment_status }}
            </h2>
        </div>
        <div class="col-12 col-md-6 p-4">
            <table class="table table-hover">
                <tbody>
                    <tr>
                        <th scope="row">Pedido criado em</th>
                        <td>{{ \Carbon\Carbon::parse($result->created_at)->format('d/m/y H:i') }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Título ou Problema</th>
                        <td>{{ $result->title }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Mensagem</th>
                        <td>{{ $result->message }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Tipo</th>
                        <td>{{ $result->type }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Produto</th>
                        <td>
                            {{ $result->product }}<br>
                            <small>R$ {{ $result->product_value }}</small>
                        </td>
                    </tr>
                    <tr>
                        @if ($result->type == 'Help Es')
                        <th scope="row">Duração da consulta</th>
                        @else
                        <th scope="row">Duração da aula</th>
                        @endif
                        <td class="d-flex align-items-center">
                            @include('svg.timer', ['fill' => '#292343e1']) <span class="ml-1">{{ $result->duration }} minutos</span>
                        </td>
                    </tr>
                    <tr>
                        @if ($result->type == 'Help Es')
                        <th scope="row">Data agendada</th>
                        @else
                        <th scope="row">Data agendada da primeira aula</th>
                        @endif
                        <td>
                            @if (!is_null($result->datetime))
                            <strong>{{ \Carbon\Carbon::parse($result->datetime)->format('d/m/y H:i') }}</strong>
                            @else
                            <small class="text-muted"><i>(Não agendado)</i></small>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- DETALHES DO CLIENTE --}}
        <div class="col-12 col-md-6 p-4 text-center align-self-center">
            <p class="mb-3">
                <i class="far fa-user-circle fa-4x"></i>
            </p>
            <h1 class="mb-md-5">
                <strong>Informações do cliente</strong>
            </h1>
        </div>
        <div class="col-12 col-md-6 p-4">
            <table class="table table-hover">
                <tbody>
                    <tr>
                        <th scope="row">Nome</th>
                        <td>
                            <p class="mb-0"><strong>{{ $result->client->name }}</strong></p>
                        </td>
                    </tr>
                    @if (!is_null($result->client->role))
                    <tr>
                        <th scope="row">Área de atuação</th>
                        <td>{{ $result->client->role }}</td>
                    </tr>
                    @endif
                    <tr>
                        <th scope="row">E-mail</th>
                        <td>{{ $result->client->email }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Telefone</th>
                        <td>
                            {{ $result->client->phone }} <br>
                            <small><i>Verificado em: {{ getDateTimeHumanized( \Carbon\Carbon::create($result->client->verified_at))  }}</i></small>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Contato de preferência</th>
                        <td>{{ $result->client->contact_via }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- DETALHES DE PAGAMENTO --}}
        <div class="col-12 col-md-6 p-4 text-center align-self-center">
            <p class="mb-3">
                <i class="fas fa-info-circle fa-4x"></i>
            </p>
            <h1 class="mb-md-5">
                @if ($result->type == 'Help Es')
                <strong>Detalhes do pagamento</strong>
                @else
                <strong>Detalhes da assinatura</strong>
                @endif
            </h1>
        </div>
        <div class="col-12 col-md-6 p-4">
            <table class="table table-hover">
                <tbody>
                    <tr>
                        <th scope="row">ID do pedido</th>
                        <td>{{ $result->payment_order_id }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Código</th>
                        <td>
                            {{ $result->payment_code }}
                        </td>
                    </tr>
                    <tr>
                        <th scope="row">Status de pagamento</th>
                        <td class="d-flex align-items-center">
                            <span class="circle-status rounded-circle mr-2
                            {{ $result->payment_status == 'pending' ? 'bg-warning' : '' }}
                            {{ $result->payment_status == 'active' ? 'bg-info' : '' }}
                            {{ $result->payment_status == 'paid' ? 'bg-success' : '' }}
                            {{ $result->payment_status == 'canceled' ? 'bg-danger' : '' }}
                            {{ $result->payment_status == 'failed' ? 'bg-danger' : '' }}">
                            </span>
                            {{ config('pagarme')['status'][$result->payment_status] ?? $result->payment_status }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>
    {{-- <h1>
        <strong>{{ $result->title }}</strong>
    </h1>
    <p class="h4">{{ $result->message }}</p> --}}
</div>
@endsection

@push('css')
<link rel="stylesheet" href="{{asset('css/admin/app-custom.css')}}">
@endpush
