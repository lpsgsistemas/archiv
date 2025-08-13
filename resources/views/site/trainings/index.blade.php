@extends('site.layout.app')

@section('content')
{{-- Cabeçalho --}}
<section class="container-fluid section-training-es-header px-0">
    <div class="container">
        <div class="row row-content justify-content-center justify-content-lg-between">
            <div class="col-12 col-sm-9 col-lg-6 col-xl-5 text-center text-lg-start py-3 py-md-5 my-lg-5 mt-5">
                <div class="mt-xxl-5">
                    <div @desktop data-aos="fade-right" @enddesktop>
                        <h1 class="fw-light text-neon-green mb-3">
                            Treinamento <br> <strong class="fw-bold">Profissional de Excel</strong>
                        </h1>
                        <div class="row">
                            <div class="col-12 col-lg-10 col-xl-8">
                                <p class="text-white mb-0 mb-lg-5">Faça do Excel sua ferramenta para crescer profissionalmente.</p>
                            </div>
                        </div>
                    </div>
                    <div class="btn-and-scroll w-100">
                        <div class="mb-0 mb-md-5 pb-lg-4" @desktop data-aos="fade-right" data-aos-delay="100" @enddesktop>
                            <a href="{{ route('site.checkout_trainings.index') }}" class="btn btn-white-to-dark-green px-5">
                                COMECE AGORA <br>
                                <small class="fw-medium"> 1ª Aula Grátis </small>
                            </a>
                        </div>
                        <div class="d-flex justify-content-center justify-content-lg-start">
                            @include('site.partials._scroll_animation')
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-img col-12 col-lg-6 col-xl-7 align-self-md-end" data-aos="fade-up" data-aos-delay="100">
                <div>
                    <img loading="lazy" width="100%" height="100%" class="object-fit-contain" src="{{ asset('images/treinamentos/homem.webp') }}" alt="Homem">
                </div>
                <div class="floating-icons">
                    <div class="icon" >@include('svg.logo-microsoft_excel', ['width' => '180'])</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Vantagens --}}
<section class="container-fluid section-advantages bg-light-gray py-5">
    <div class="container py-3 py-md-5">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="text-dark-green fw-light mb-5">Por que aprender <strong class="fw-bold">Excel?</strong></h2>
            </div>
        </div>
        <div class="row align-items-center justify-content-center justify-content-xl-between">
            <div class="col-12 col-xl-4 col-xxl-3 order-0 pe-xl-0">
                <div class="row">
                    <div class="col-12 col-md-6 col-xl-12" @desktop data-aos="fade-up" data-aos-delay="0" @enddesktop>
                        <div class="card-green dark-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Satisfação Pessoal</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">O conhecimento avançado em Excel ajuda você a organizar suas ideias e gerir melhor seu tempo.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-12" @desktop data-aos="fade-up" data-aos-delay="100" @enddesktop>
                        <div class="card-green dark-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Mais oportunidades</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">O Excel te dá opções de carreira e de escolher onde trabalhar por ser uma ferramenta multitarefas.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12" @desktop data-aos="fade-up" data-aos-delay="200" @enddesktop>
                        <div class="card-green dark-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Desenvolvimento de hard e soft skills</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Um Profissional de Excel tem a lógica analítica, o raciocínio estratégico e o pensamento criativo desenvolvidos.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-4 col-xxl-3 order-1 order-xl-2 ps-xl-0">
                <div class="row">
                    <div class="col-12 col-md-6 col-xl-12" @desktop data-aos="fade-up" data-aos-delay="50" @enddesktop>
                        <div class="card-green dark-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Reconhecimento</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Habilidades avançadas no uso da ferramenta Excel faz de você o “Cara do Excel” ou a “Miss Excel” da Empresa.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-12" @desktop data-aos="fade-up" data-aos-delay="150" @enddesktop>
                        <div class="card-green dark-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Aumento de salário</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Um Profissional de Excel, no mínimo, recebe 12% a mais que seus colegas de profissão.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12" @desktop data-aos="fade-up" data-aos-delay="250" @enddesktop>
                        <div class="card-green dark-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Crescimento Profissional</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Evolua mais rapidamente na sua carreira, seja ela qual for, por ser uma pessoa mais eficiente com o Excel.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-9 col-xl-4 col-xxl-6 text-center order-2 order-xl-1 mt-5 mt-xl-0">
                @include('svg.ilustra-1')
            </div>
        </div>

        <div class="row justify-content-center mt-5 pt-xl-4">
            <div class="col-auto">
                <a href="{{ route('site.checkout_trainings.index') }}" class="btn btn-dark-green-to-neon-green px-5">
                    COMECE AGORA <br>
                    <small class="fw-medium"> 1ª Aula Grátis </small>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Ajuda (frases) --}}
<section class="container-fluid section-gradient py-5 px-0">
    <div class="container py-3 py-md-5 my-lg-5">
        <div class="row justify-content-center text-white text-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-10 px-xl-0">
                <div @desktop data-aos="fade-up" data-aos-delay="0" @enddesktop>
                    <h2 class="title max fw-light mb-4">
                        Você se vê como um profissional da área de <br> <span class="highlight-white typed-element">Finanças?</span> <br> Então esse treinamento é para você.
                    </h2>
                    <p class="mb-5">Aprenda do zero ao avançado em 5 meses.</p>
                </div>
                <div @desktop data-aos="fade-up" data-aos-delay="200" @enddesktop>
                    <a href="{{ route('site.checkout_trainings.index') }}" class="btn btn-neon-green-to-dark-green px-5">
                        COMECE AGORA <br>
                        <small class="fw-medium"> 1ª Aula Grátis </small>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Planilha --}}
<section class="container-fluid section-sheet-help-es py-5 px-0">
    <div class="sheet">@include('svg.planilha')</div>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-10 col-md-10 col-lg-8 col-xl-7">
                <div class="text-center mb-4 mt-5 mt-lg-4" @desktop data-aos="fade-up" data-aos-delay="0" @enddesktop>
                    <h2 class="text-dark-green fw-light mb-0">
                        Sua Trilha Profissional de <strong class="fw-bold">Excel</strong>
                    </h2>
                </div>

                <div class="card-number observer-anchor" @desktop data-aos="fade-up" data-aos-once="false" data-aos-delay="100" @enddesktop>
                    <div class="card-wrap">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-auto d-flex justify-content-center">
                                <div class="circle">1</div>
                            </div>
                            <div class="col-12 col-md text-center my-3 my-md-0 pe-md-5">
                                <p class="text-title text-dark-green mb-0">
                                    <strong>Agendamento da 1ª Aula<span class="text-hidden">:</span></strong>
                                </p>
                                <p class="text-hidden mb-0 px-lg-4">Descubra a didática e metodologia do treinamento que vai alavancar sua carreira profissional;</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-number observer-anchor" @desktop data-aos="fade-up" data-aos-once="false" data-aos-delay="200" @enddesktop>
                    <div class="card-wrap">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-auto d-flex justify-content-center">
                                <div class="circle">2</div>
                            </div>
                            <div class="col-12 col-md text-center my-3 my-md-0 pe-md-5">
                                <p class="text-title text-dark-green mb-0">
                                    <strong>Curso Nível Excel Fundamental<span class="text-hidden">:</span></strong>
                                </p>
                                <p class="text-hidden mb-0 px-lg-4">Aprenda na prática os fundamentos para a construção de planilhas eficientes.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-number observer-anchor" @desktop data-aos="fade-up" data-aos-once="false" data-aos-delay="300" @enddesktop>
                    <div class="card-wrap">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-auto d-flex justify-content-center">
                                <div class="circle">3</div>
                            </div>
                            <div class="col-12 col-md text-center my-3 my-md-0 pe-md-5">
                                <p class="text-title text-dark-green mb-0">
                                    <strong>Curso Nível Excel Essencial<span class="text-hidden">:</span></strong>
                                </p>
                                <p class="text-hidden mb-0 px-lg-4">Desenvolva projetos que simulam casos reais do cotidiano de grandes empresas.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-number observer-anchor" @desktop data-aos="fade-up" data-aos-once="false" data-aos-delay="400" @enddesktop>
                    <div class="card-wrap">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-auto d-flex justify-content-center">
                                <div class="circle">4</div>
                            </div>
                            <div class="col-12 col-md text-center my-3 my-md-0 pe-md-5">
                                <p class="text-title text-dark-green mb-0">
                                    <strong>Curso Nível Excel Avançado<span class="text-hidden">:</span></strong>
                                </p>
                                <p class="text-hidden mb-0 px-lg-4">Adquira independência para criar soluções em análise de dados complexas e criativas.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-green-2 text-center" @desktop data-aos="fade-up" data-aos-once="false" data-aos-delay="500" @enddesktop>
                    <div class="card-wrap">
                        <p class="mb-0">CERTIFICAÇÃO PROFISSIONAL EXCEL SOLUTIONS</p>
                    </div>
                </div>

                <div class="mt-4 pt-3 text-center" @desktop data-aos="fade-up"  data-aos-once="false" data-aos-delay="600" @enddesktop>
                    <a href="{{ route('site.checkout_trainings.index') }}" class="btn btn-dark-green-to-neon-green px-5">
                        COMECE AGORA <br>
                        <small class="fw-medium"> 1ª Aula Grátis </small>
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- Diferenciais dos Treinamentos Excel Solutions --}}
<section class="container-fluid section-differences bg-light-gray py-5">
    <div class="container py-3 py-md-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-6 col-xxl-5 text-center">
                <h2 class="text-dark-green mb-0">Diferenciais dos Treinamentos Excel Solutions</h2>
            </div>
        </div>

        <div class="row justify-content-between">
            <div class="col-12 col-md-6 col-xxl-3 mt-5 pt-md-5" @desktop data-aos="fade-up" data-aos-delay="0" @enddesktop>
                <div class="card-circle">
                    <div class="icon p-1">
                        @include('svg.aula-ao-vivo')
                    </div>
                    <div class="text-center mt-5">
                        <h3 class="text-dark-green">
                            <strong>Aula ao vivo online</strong>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xxl-3 mt-5 pt-md-5" @desktop data-aos="fade-up" data-aos-delay="100" @enddesktop>
                <div class="card-circle">
                    <div class="icon p-1">
                        @include('svg.aprendizado-evolutivo')
                    </div>
                    <div class="text-center mt-5">
                        <h3 class="text-dark-green">
                            <strong>Aprendizado Evolutivo</strong>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xxl-3 mt-5 pt-md-5" @desktop data-aos="fade-up" data-aos-delay="200" @enddesktop>
                <div class="card-circle">
                    <div class="icon p-1">
                        @include('svg.suporte-instrutor')
                    </div>
                    <div class="text-center mt-5">
                        <h3 class="text-dark-green">
                            <strong>Suporte do instrutor</strong>
                        </h3>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 col-xxl-3 mt-5 pt-md-5" @desktop data-aos="fade-up" data-aos-delay="300" @enddesktop>
                <div class="card-circle">
                    <div class="icon p-1">
                        @include('svg.certificacao')
                    </div>
                    <div class="text-center mt-5">
                        <h3 class="text-dark-green">
                            <strong>Certificação de verdade</strong>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Depoimentos --}}
<section class="container-fluid bg-white overflow-hidden py-5 px-0">
    <div class="container py-3 pt-md-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6 text-center" @desktop data-aos="fade-up" @enddesktop>
                <h3 class="h2 text-dark-green mb-0">
                    Conheça algumas histórias que nós fizemos parte
                </h3>
            </div>
        </div>
        {{-- Slides --}}
        <div class="swiper-testimonies mt-5" @desktop data-aos="fade-up" data-aos-delay="100" @enddesktop>
            <div class="swiper-wrapper align-items-lg-stretch">
                <!-- Slides -->
                @foreach ($testimonies as $item)
                <div class="swiper-slide ">
                    <div class="slide-content bg-light-gray">
                        <div class="text-center text-md-start px-md-3 h-100">
                            {{-- <div class="col-9 col-md-4 col-lg-3">
                                <img loading="lazy" width="100%" class="object-fit-cover rounded-circle" src="{{ asset('images/help-es/exemplo.webp') }}" alt="{{ $item['name'] }}">
                            </div> --}}
                            <div>{!! $item['description'] !!}</div>
                            <p class="mb-1 mt-4">
                                <strong class="text-dark-green">{{ $item['name'] }}</strong>, {{ $item['role'] }}
                            </p>
                            @include('svg.stars')
                            {{-- <div class="col-12 px-md-3">
                            </div> --}}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="row justify-content-center text-dark-green mt-4">
                <div class="col-1 col-sm-auto pt-3 px-0">
                    <div class="swiper-btn-prev swiper-testimonies-button-prev px-2">@include('svg.arrow_right')</div>
                </div>
                <div class="col-8 col-sm-auto pt-3">
                    <div class="pagination-green-bullets swiper-testimonies-pagination"></div>
                </div>
                <div class="col-1 col-sm-auto pt-3 px-0">
                    <div class="swiper-btn-next swiper-testimonies-button-next px-2">@include('svg.arrow_right')</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Perguntas Frequentes --}}
<section class="container-fluid bg-light-gray px-0 py-5">
    <div class="container py-3 pt-md-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6 text-center" @desktop data-aos="fade-up" @enddesktop>
                <h3 class="h2 text-dark-green mb-3">
                    Perguntas Frequentes
                </h3>
                <p class="mb-0">
                    Um guia completo para garantir que você tenha todas as informações necessárias antes de contratar nosso Treinamento.
                </p>
            </div>
        </div>
        {{-- FAQ --}}
        <div class="row justify-content-center mt-3">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6">
                <div class="accordion accordion-flush accordion-help-es" id="accordionFaq">
                    @foreach ($faqs as $key => $item)
                    <div class="accordion-item mt-3" @desktop data-aos="fade-up" data-aos-delay="{{ $key }}00" @enddesktop>
                        <h3 class="accordion-header">
                            <button class="accordion-button bg-white {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq{{ $key }}" aria-expanded="true" aria-controls="collapseFaq{{ $key }}">
                                <strong>{{ $item['title'] }}</strong>
                            </button>
                        </h3>
                        <div id="collapseFaq{{ $key }}" class="accordion-collapse bg-white collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#accordionFaq">
                            <div class="accordion-body px-4 pt-0 mb-2">
                                {!! $item['description'] !!}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-3 text-center" @desktop data-aos="fade-up" data-aos-delay="100" @enddesktop>
                    <a href="{{ route('site.checkout_trainings.index') }}" class="btn btn-dark-green-to-neon-green px-5">
                        COMECE AGORA <br>
                        <small class="fw-medium"> 1ª Aula Grátis </small>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('js')
<script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
<script>
    // var swipRoles = document.querySelector(".swiper-roles").swiper;
    // console.log(mySwiper);
    var typed = new Typed('.typed-element', {
        strings: ['Gestão de Projetos?', 'Recursos Humanos?', 'Marketing?', 'Venda?', 'Logística?', 'Educação?', 'Finanças?',],
        typeSpeed: 60,
        backSpeed: 20,
        startDelay: 0,
        backDelay: 3100,
        loop: true,
        // preStringTyped: (self) => {
        //     swipRoles.slideNext();
        // },
    });
</script>
@endpush
