<div class="py-5">
    {{-- STEPS DO CADASTRO --}}
    @if ($step == 4)
    <section class="container section-steps-form">
        <div class="row justify-content-center">
            <div class="col-11 col-md-9 col-lg-5 col-xl-5 col-xxl-4 steps-wrap">
                <div class="steps-form">
                    @for ($i = 1; $i <=4; $i++)
                    <div class="step active"> <p class="mb-0">{{ $i }}</p> </div>
                    @endfor
                </div>
            </div>
        </div>
        <div class="row d-md-none mt-4">
            <div class="col-12">
                <p class="text-dark-green d-flex align-items-center justify-content-center mb-0">
                    @include('svg.lock') <strong class="ms-2">Ambiente 100% seguro</strong>
                </p>
            </div>
        </div>
    </section>
    @endif

    {{-- ----------------------------------------------- --}}
    {{-- STEP 4: AGENDAR HORÁRIO --}}
    @if ($step == 4)
    <section class="container pt-5 py-lg-3">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7 text-center">

                @if ($appointment->type == 'Help Es')
                <h1 class="fw-normal text-dark-green mb-3">
                    Vamos agendar seu <i>Help</i><strong class="fw-bold">ES</strong>
                </h1>
                <p class="text-medium-gray mb-0 px-md-5">
                    Aproveite melhor seu tempo com nosso Especialista definindo antecipadamente os problemas que irão abortar no tempo contrato.
                </p>

                @else
                <h1 class="fw-normal text-dark-green mb-3">
                    Vamos agendar <strong class="fw-bold">sua 1ª aula</strong>
                </h1>
                <p class="text-medium-gray mb-0 px-md-5">
                    Nesta primeira aula vamos fazer uma introdução para conhecer você um pouco mais e alinhar as expectativas para o Treinamento.
                </p>
                @endif

                <div class="mt-5">
                    <p class="h3 fw-normal text-dark-green">Qual desses horários é melhor para você?</p>
                </div>
            </div>
        </div>

        {{-- form: horários --}}
        <div class="row justify-content-center mt-4">
            <div class="col-12 col-md-8 col-lg-7">
                <div class="bg-light-gray p-4 rounded-md py-md-5">
                    <form wire:submit.prevent="submitStepFour" class="form-dates">
                        @csrf

                        <div class="text-center">
                            @include('svg.calendar')
                            <p class="mb-3 mt-2">
                                <strong>Selecione uma data</strong>
                            </p>

                            <ul class="form-dates nav nav-tabs justify-content-center" id="tabDates" role="tablist">
                                @foreach ($availableDates as $key => $item)
                                <li class="nav-item" role="presentation">
                                    <button wire:ignore.self class="nav-link btn-radio-date" id="{{ $key }}-tab" data-bs-toggle="tab" data-bs-target="#{{ $key }}-tab-pane" type="button" role="tab" aria-controls="{{ $key }}-tab-pane" aria-selected="true">
                                        @if (!is_string($item['date']))
                                        <p class="mb-0">
                                            {{ $item['date']->isoFormat('ddd') }}
                                        </p>
                                        <p class="mb-0">
                                            {{ $item['date']->day }}
                                        </p>
                                        <p class="mb-0">
                                            {{ $item['date']->isoFormat('MMM') }}
                                        </p>
                                        @endif
                                    </button>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                        {{-- horários --}}
                        <div class="tab-content" id="myTabContent">
                            @foreach ($availableDates as $key => $item)
                            <div wire:ignore.self class="tab-pane fade" id="{{ $key }}-tab-pane" role="tabpanel" aria-labelledby="{{ $key }}-tab" tabindex="0">
                                <div class="text-center mt-5">
                                    @include('svg.clock')
                                    <p class="mb-0 mt-2">
                                        <strong>Selecione um horário</strong>
                                    </p>
                                </div>

                                <div class="row justify-content-center @error('agenda.datetime') error-field @enderror">
                                    @foreach ($item['times'] as $i => $time)
                                    <div class="col-12 col-md-10 col-lg-8 mt-4">
                                        <input type="radio" class="btn-check" id="optTime-{{ $key }}-{{ $i }}" autocomplete="off" name="datetime" wire:model.defer="agenda.datetime" value="{{$time}}">
                                        <label class="btn btn-radio-time" for="optTime-{{ $key }}-{{ $i }}">
                                            @if (!is_string($time))
                                                <p class="mb-0">
                                                    {{ $time->format('H:i') }}
                                                </p>
                                                @if (isset($appointment) && !is_null($appointment['duration']))
                                                <p class="mb-0">
                                                    {{ $time->addMinutes($appointment['duration'])->format('H:i') }}
                                                </p>
                                                @endif
                                            @endif
                                        </label>
                                    </div>
                                    @endforeach

                                </div>
                            </div>
                            @endforeach

                            <div class="mt-4">
                                @error('agenda.datetime')
                                <div class="error text-center">
                                    <small>{{ $message }}</small>
                                </div>
                                @enderror
                            </div>

                        </div>

                        <div class="text-center mt-5">
                            <button id="confirmData" class="btn btn-dark-green-to-neon-green px-5" type="submit">
                                <div class="d-flex justify-content-center align-items-center">
                                    Confirmar data
                                    <div wire:loading class="spinner-border @mobile text-dark-green @elsemobile text-neon-green @endmobile spinner-border-sm mt-1 ms-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

    </section>


    {{-- ----------------------------------------------- --}}
    {{-- Confirmação do agendamento --}}
    @elseif ($step == 5)
    <section class="container pt-5 py-lg-3">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6 col-xxl-5 text-center">

                <div class="mb-4">
                    @include('svg.check')
                </div>
                @if ($appointment->type == 'Help Es')
                <h1 class="fw-normal text-dark-green mb-3">
                    Oba! seu <i>Help</i><strong class="fw-bold">ES</strong> foi agendado com sucesso!
                </h1>
                <p class="text-medium-gray mb-0">
                    Enviamos um e-mail para você confirmando a sua consulta.
                </p>

                @else
                <h1 class="fw-normal text-dark-green mb-3">
                    Oba! <strong class="fw-bold">Sua 1ª aula</strong> foi agendada com sucesso!
                </h1>
                <p class="text-medium-gray mb-0">
                    Em breve você receberá um e-mail com todas as instruções de como acessar a sua primeira aula no dia e horário agendados. <br> <strong>Fique atento e verifique a sua caixa de SPAM!</strong>
                </p>
                @endif

            </div>
        </div>

        {{-- confirmação de horários --}}
        @if (!is_null($appointment))
        <div class="row justify-content-center">

            @php
            $getDate = \Carbon\Carbon::create($appointment->datetime);
            @endphp
            <div class="col-12 col-md-6 col-lg-5 mt-5">
                <div class="bg-light-gray d-flex align-items-center justify-content-center rounded-md p-4 py-md-5 h-100">
                    <div class="row align-items-center w-100">
                        <div class="col-12 col-md-3 text-center">
                            @include('svg.calendar', ['width' => '40'])
                        </div>
                        <div class="col-12 col-md text-center text-md-start mt-3 mt-md-0">
                            <p class="h4 mb-0">
                                <strong>{{ Str::ucfirst( $getDate->dayName)}} <br>
                                {{ getDateHumanized($getDate) }}
                                </strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-5 mt-5">
                <div class="bg-light-gray d-flex align-items-center justify-content-center rounded-md p-4 py-md-5 h-100">
                    <div class="row align-items-center w-100">
                        <div class="col-12 col-md-3 text-center">
                            @include('svg.clock', ['width' => '40'])
                        </div>
                        <div class="col-12 col-md text-center text-md-start mt-3 mt-md-0">
                            <p class="h4 mb-0">
                                <strong>Das {{ $getDate->format('H:i') }}h às {{ $getDate->addMinutes($appointment->duration)->format('H:i') }}h</strong>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        @endif
    </section>
    @endif
</div>

@push('js')
<script>
    window.onload = function() {
        Livewire.emit('emitDatalayer');
    }

    @if ($step == 4 & $appointment->type == "Treinamento")
    Swal.fire({
        title: "Pagamento confirmado com sucesso",
        text: "Agora você pode prosseguir com o agendamento da sua 1ª Aula.",
        icon: "success",
    });
    @endif

    @if ($step == 4 & $appointment->type == "Help Es")
    Swal.fire({
        title: "Pagamento confirmado com sucesso",
        text: "Agora você pode prosseguir com o agendamento do seu HelpES.",
        icon: "success",
    });
    @endif

    window.addEventListener('confirm-date', event => {
        Swal.fire({
            title: 'Confirmar agendamento',
            html: 'Você deseja agendar a sua consulta para o dia <strong>' + event.detail.date + '</strong>, às <strong>' + event.detail.time + 'h</strong>?' ,
            // reverseButtons: true,
            showDenyButton: true,
            denyButtonText: 'Cancelar',
            confirmButtonText: 'Confirmar',
        }).then((result) => {
            if (result.isConfirmed) {
                Livewire.emit('confirmedStepFour');
                console.log(result);
            }
        });

        // Swal.fire({
        //     title: "Do you want to save the changes?",
        //     showDenyButton: true,
        //     showCancelButton: true,
        //     confirmButtonText: "Save",
        //     denyButtonText: `Don't save`
        // }).then((result) => {
        //     /* Read more about isConfirmed, isDenied below */
        //     if (result.isConfirmed) {
        //         Swal.fire("Saved!", "", "success");
        //     } else if (result.isDenied) {
        //         Swal.fire("Changes are not saved", "", "info");
        //     }
        // });
    })

    $(document).on('click', '.btn-radio-time', function (e) {
        var offsetDiv = $("#confirmData").offset().top;
        $("html, body").animate({ scrollTop: offsetDiv }, 200);
    });
</script>
@endpush
