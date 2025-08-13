@extends('site.layout.app')

@section('content')
    @if($appointment->payment_status == 'paid' || $appointment->payment_status == 'active')
        @livewire('site.component.appointment.index', ['appointment' => $appointment])
    @else
    <section class="container py-5">
        <div class="row justify-content-center py-5">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6 col-xxl-5 text-center">

                <div class="mb-4">
                    @include('svg.cancel')
                </div>
                <h1 class="fw-normal text-dark-green mb-3">
                    Houve um erro ao processar o pagamento
                </h1>
                <p class="text-medium-gray mb-4 pb-1">
                    Recarregue a página ou tente fazer o pedido novamente.
                </p>
                <button class="btn btn-dark-green-to-neon-green" onclick="window.location.reload();">
                    Recarregar página
                </button>
            </div>
        </div>
    </section>
    @endif
@endsection
