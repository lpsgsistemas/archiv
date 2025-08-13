@extends('site.layout.app')

@section('content')
{{-- Cabeçalho --}}
<section class="container-fluid section-help-es-header px-0">
    <div class="container">
        <div class="row row-content justify-content-center justify-content-lg-between">
            <div class="col-12 col-sm-9 col-lg-6 col-xl-5 text-center text-lg-start py-3 py-md-5 my-lg-5 mt-5">
                <div class="mt-xxl-5">
                    <div @desktop data-aos="fade-right" @enddesktop>
                        <h1 class="fw-light text-white mb-3">
                            Precisa de ajuda com planilhas em <strong class="fw-bold">Excel?</strong> <br>
                            <div class="mt-3">
                                <i>Help</i><strong class="fw-bold">ES</strong> é a <strong class="fw-bold">Solução!</strong>
                            </div>
                        </h1>
                        <div class="row">
                            <div class="col-12 col-lg-10 col-xl-8">
                                <p class="text-neon-green mb-0 mb-lg-5">Seu tempo com um Especialista Excel Solutions para resolver qualquer problema com suas planilhas.</p>
                            </div>
                        </div>
                    </div>
                    <div class="btn-and-scroll w-100">
                        <div class="mb-0 mb-md-5 pb-lg-4" @desktop data-aos="fade-right" data-aos-delay="100" @enddesktop>
                            <a href="{{ route('site.checkout_help_es.index') }}" class="btn btn-neon-green-to-dark-green">Preciso de um HelpES</a>
                        </div>
                        <div class="d-flex justify-content-center justify-content-lg-start">
                            @include('site.partials._scroll_animation')
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-img col-12 col-lg-6 col-xl-7 align-self-md-end">
                <div data-aos="fade-up" data-aos-delay="100">
                    <img loading="lazy" width="100%" height="100%" class="object-fit-contain" src="{{ asset('images/help-es/homem-laptop-2.webp') }}" alt="Homem com laptop">
                </div>
                <div class="floating-icons">
                    <div class="icon" >@include('svg.logo-microsoft_excel', ['width' => '124'])</div>
                    <div class="icon" >@include('svg.logo-microsoft_excel', ['width' => '84'])</div>
                    <div class="icon" >@include('svg.logo-microsoft_excel', ['width' => '50'])</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Vantagens --}}
<section class="container section-advantages py-5">
    <div class="py-3 py-md-5">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="text-dark-green fw-light mb-5">Por que contratar o <i>Help</i><strong class="fw-bold">ES?</strong></h2>
            </div>
        </div>
        <div class="row justify-content-center justify-content-xl-between align-items-center">
            <div class="col-12 col-xl-4 col-xxl-3 order-0 pe-xl-0">
                <div class="row ">
                    <div class="col-12 col-md-6 col-xl-12" @desktop data-aos="fade-up" data-aos-delay="0" @enddesktop>
                        <div class="card-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Foco na sua necessidade, do jeito certo</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Consultoria personalizada para o seu problema. Nossos especialistas estão prontos para auxiliar nos desafios que você enfrenta no Excel.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-12" @desktop data-aos="fade-up" data-aos-delay="100" @enddesktop>
                        <div class="card-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Não perca mais tempo, nós ajudamos a resolver</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">O tempo perdido tentando resolver um problema que você está tendo dificuldade no Excel pode custar mais caro do que você pensa. Deixe com a gente.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12" @desktop data-aos="fade-up" data-aos-delay="200" @enddesktop>
                        <div class="card-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Confidencialidade e Profissionalismo</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Conte com um serviço confidencial e profissional, garantindo que suas informações e dados sejam tratados com a máxima segurança e ética.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-4 col-xxl-3 order-1 order-xl-2 ps-xl-0">
                <div class="row">
                    <div class="col-12 col-md-6 col-xl-12" @desktop data-aos="fade-up" data-aos-delay="50" @enddesktop>
                        <div class="card-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Evite erros críticos que prejudiquem o seu trabalho</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Corrija problemas que poderiam prejudicar suas análises ou tomadas de decisão, garantindo precisão e integridade em suas planilhas.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-12" @desktop data-aos="fade-up" data-aos-delay="150" @enddesktop>
                        <div class="card-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Tenha o seu problema resolvido e aprenda junto</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Aproveite a oportunidade de aprender enquanto resolve seus problemas. Adquira conhecimento prático e aplique em trabalhos futuros.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12" @desktop data-aos="fade-up" data-aos-delay="250" @enddesktop>
                        <div class="card-green py-3">
                            <div class="card-wrap">
                                <div class="card-header">
                                    <p class="mb-0">Contrate por tempo, apenas para o que precisar</p>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Tenha ajuda sempre que precisar! Seja para uma rápida consulta de 15 minutos ou para uma consultoria mais completa</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-9 col-lg-7 col-xl-4 col-xxl-6 order-2 order-xl-1 mt-4 mt-xl-0 px-xxl-5">
                <img loading="lazy" width="100%" height="100%" class="object-fit-contain" src="{{ asset('images/help-es/comp_crop.webp') }}" alt="Excel Solutions">
            </div>
        </div>

        <div class="row justify-content-center mt-5 pt-xl-4">
            <div class="col-auto">
                <a href="{{ route('site.checkout_help_es.index') }}" class="btn btn-dark-green-to-neon-green">
                    Preciso de um HelpES
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Ajuda (frases) --}}
<section class="container-fluid section-gradient py-5 px-0">
    <div class="container py-3 py-md-5 my-lg-5">
        <div class="row justify-content-center text-white text-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6 px-xl-0">
                <div @desktop data-aos="fade-up" data-aos-delay="0" @enddesktop>
                    <h2 class="title fw-light mb-4">
                        Se eu precisar de ajuda com <br> <span class="highlight-dark-green text-neon-green typed-element"></span>, <br>vocês podem me ajudar?
                    </h2>
                    <div class="row justify-content-center">
                        <div class="col-12 col-xl-9">
                            <p class="mb-5">Se o seu problema está em uma planilha do Excel, considere o problema resolvido. Não importa qual seja a complicação, somos especialistas em criar soluções inteligentes para problemas simples e complexos.</p>
                        </div>
                    </div>
                </div>
                <div @desktop data-aos="fade-up" data-aos-delay="200" @enddesktop>
                    <a href="{{ route('site.checkout_help_es.index') }}" class="btn btn-neon-green-to-dark-green">Preciso de um HelpES</a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container-fluid section-sheet-help-es py-5 px-0">
    <div class="sheet">@include('svg.planilha')</div>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-10 col-md-10 col-lg-8 col-xl-7">
                <div class="text-center mb-4 mt-5 mt-lg-4" @desktop data-aos="fade-up" data-aos-delay="0" @enddesktop>
                    <h2 class="text-dark-green fw-light mb-0">
                        Como contratar o <i>Help<strong class="fw-bold">ES?</strong></i>
                    </h2>
                </div>

                <div class="card-number observer-anchor" @desktop data-aos="fade-up" data-aos-once="false" data-aos-delay="100" @enddesktop>
                    <div class="card-wrap">
                        <div class="row align-items-center">
                            <div class="col-12 col-md-auto d-flex justify-content-center">
                                <div class="circle">1</div>
                            </div>
                            <div class="col-12 col-md text-center my-3 my-md-0">
                                <p class="text-dark-green mb-0">
                                    <strong>Você esta com problemas em suas planilhas em Excel.</strong>
                                </p>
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
                            <div class="col-12 col-md text-center my-3 my-md-0">
                                <p class="text-dark-green mb-0">
                                    <strong>Clique no botão PRECISO DE UM HelpES;</strong>
                                </p>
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
                            <div class="col-12 col-md text-center my-3 my-md-0">
                                <p class="text-dark-green mb-0">
                                    <strong>Escolha o tempo que precisa com um Especialista Excel Solutions</strong>
                                </p>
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
                            <div class="col-12 col-md text-center my-3 my-md-0">
                                <p class="text-dark-green mb-0">
                                    <strong>Agende o melhor dia e horário para o seu HelpES</strong>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-green-2 text-center" @desktop data-aos="fade-up" data-aos-once="false" data-aos-delay="500" @enddesktop>
                    <div class="card-wrap">
                        <p class="mb-0">PROBLEMA RESOLVIDO</p>
                    </div>
                </div>

                <div class="mt-4 pt-3 text-center" @desktop data-aos="fade-up"  data-aos-once="false" data-aos-delay="600" @enddesktop>
                    <a href="{{ route('site.checkout_help_es.index') }}" class="btn btn-dark-green-to-neon-green">Preciso de um HelpES</a>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- Depoimentos --}}
<section class="container-fluid bg-light-gray overflow-hidden py-5 px-0">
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
            <div class="swiper-wrapper">
                <!-- Slides -->
                @foreach ($testimonies as $item)
                <div class="swiper-slide">
                    <div class="slide-content">
                        <div class="row justify-content-center align-items-center text-center text-md-start">
                            {{-- <div class="col-9 col-md-4 col-lg-3">
                                <img loading="lazy" width="100%" class="object-fit-cover rounded-circle" src="{{ asset('images/help-es/exemplo.webp') }}" alt="{{ $item['name'] }}">
                            </div>--}}
                            <div class="col-12 px-md-3">
                                <p class="mb-4">
                                    {{ $item['description'] }}
                                </p>
                                <p class="mb-1">
                                    <strong class="text-dark-green">{{ $item['name'] }}</strong>, {{ $item['role'] }}
                                </p>
                                @include('svg.stars')
                            </div>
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
<section class="container py-5 pb-xl-4">
    <div class="py-3 pt-md-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6 text-center" @desktop data-aos="fade-up" @enddesktop>
                <h3 class="h2 text-dark-green mb-3">
                    Perguntas Frequentes
                </h3>
                <p class="mb-0">
                    Um guia completo para garantir que você tenha todas as informações necessárias antes de contratar nossos especialistas.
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
                            <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFaq{{ $key }}" aria-expanded="true" aria-controls="collapseFaq{{ $key }}">
                                <strong>{!! $item['title'] !!}</strong>
                            </button>
                        </h3>
                        <div id="collapseFaq{{ $key }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#accordionFaq">
                            <div class="accordion-body px-4 pt-0 mb-2">
                                {!! $item['description'] !!}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Agende --}}
<section class="container-fluid schedule-help-es px-0">
    <div class="container">
        <div class="row justify-content-center align-items-end">
            <div class="col-text col-12 col-sm-9 col-lg-6 col-xxl-5 text-center text-lg-start py-4 my-3 my-md-5 pe-xl-3">
                <div class="pb-xl-4 pb-xxl-0">
                    <h2 class="h1 text-white mb-0"  @desktop data-aos="fade-up" @enddesktop>
                        Agende um HelpES agora mesmo e tenha <br> <span class="highlight-dark-green">seu problema resolvido!</span>
                    </h2>
                    <div class="btn-and-scroll w-100 mt-5" @desktop data-aos="fade-up" data-aos-delay="100" @enddesktop>
                        <a href="{{ route('site.checkout_help_es.index') }}" class="btn btn-white-to-dark-green">Preciso de um HelpES</a>
                    </div>
                </div>
            </div>
            <div class="col-img col-12 col-lg-6 col-xl-4 align-self-md-end">
                <div>
                    <img loading="lazy" width="510" height="600" class="object-fit-contain" src="{{ asset('images/help-es/homem-laptop.webp') }}" alt="Homem com laptop">
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('js')
<script src="https://unpkg.com/typed.js@2.1.0/dist/typed.umd.js"></script>
<script>
    var typed = new Typed('.typed-element', {
        strings: ['Erros em fórmulas', 'Automatização de tarefas', 'Criação de Dashboards', 'Tabela dinâmica', 'MACROS', 'Power Query', 'Importação de dados'],
        typeSpeed: 60,
        backSpeed: 20,
        startDelay: 0,
        backDelay: 3100,
        loop: true,
    });
</script>
@endpush
