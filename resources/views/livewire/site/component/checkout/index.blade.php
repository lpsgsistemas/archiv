<div class="py-5">
    {{-- STEPS DO CADASTRO --}}
    <section class="container section-steps-form">
        <div class="row justify-content-center">
            <div class="col-11 col-md-9 col-lg-5 col-xl-5 col-xxl-4 steps-wrap">
                <div class="steps-form">
                    <div class="step {{ $step < 2  ? 'active' : '' }}"> <p class="mb-0">1</p> </div>
                    <div class="step {{ $step == 2  ? 'active' : '' }}"> <p class="mb-0">2</p> </div>
                    <div class="step {{ $step == 3  ? 'active' : '' }}"> <p class="mb-0">3</p> </div>
                    <div class="step"> <p class="mb-0">4</p> </div>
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


    {{-- ----------------------------------------------- --}}
    {{-- STEP 1: CADASTRO --}}
    @if ($step == 1)
    <section class="container pt-5 py-lg-3">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6 text-center">
                @if ($type == 'Help Es')
                <h1 class="fw-normal text-dark-green mb-3">
                    <i>Help</i><strong class="fw-bold">ES</strong> - Cadastro
                </h1>
                @else
                <h1 class="fw-normal text-dark-green mb-3">
                    Cadastro do aluno
                </h1>
                @endif
                <p class="text-medium-gray mb-0">Preencha o formulário abaixo com seus dados para saber mais.</p>
            </div>
        </div>

        {{-- form: cadastro --}}
        <div class="row justify-content-center pt-5">
            <div class="col-12 col-md-10 col-lg-8">
                <form wire:submit.prevent="submitStepOneRegister" class="form-default">
                    @csrf
                    <div class="row">
                        {{-- Nome --}}
                        <div class="col-12 col-lg-6 mb-4 @error('form.name') error-field @enderror">
                            <div class="input-group">
                                <span class="input-group-text" id="addon-name">@include('svg.user')</span>
                                <input type="text" class="form-control" placeholder="Nome Completo" aria-label="Nome Completo" aria-describedby="addon-name" wire:model.defer="form.name">
                            </div>
                            @error('form.name')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- E-mail --}}
                        <div class="col-12 col-lg-6 mb-4 @error('form.email') error-field @enderror">
                            <div class="input-group">
                                <span class="input-group-text" id="addon-email">@include('svg.arroba')</span>
                                <input type="email" class="form-control" placeholder="E-mail" aria-label="E-mail" aria-describedby="addon-email" wire:model.defer="form.email">
                            </div>
                            @error('form.email')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Telefone --}}
                        <div class="col-12 col-lg-6 mb-4 @error('form.phone') error-field @enderror">
                            <div class="input-group">
                                <span class="input-group-text" id="addon-phone">@include('svg.phone')</span>
                                <input type="text" class="form-control phone-mask" placeholder="Telefone" aria-label="Telefone" aria-describedby="addon-phone" wire:model.defer="form.phone">
                            </div>
                            @error('form.phone')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Tipo de problema / Área de atuação --}}
                        @if ($type == 'Help Es')
                        <div class="col-12 col-lg-6 mb-5 mb-md-4 @error('form.problem') error-field @enderror">
                            <div wire:ignore>
                                <select class="selectpicker" aria-label="Que tipo de problema você está tendo?" wire:model.defer="form.problem" data-none-selected-text="Que tipo de problema você está tendo?" multiple>
                                    <option value="" disabled>Selecione uma ou mais opções</option>
                                    <option value="Erros em fórmulas">Erros em fórmulas</option>
                                    <option value="Automatização de tarefas">Automatização de tarefas</option>
                                    <option value="Criação de Dashboards">Criação de Dashboards</option>
                                    <option value="Tabela dinâmica">Tabela dinâmica</option>
                                    <option value="MACROS">MACROS</option>
                                    <option value="Power Query">Power Query</option>
                                    <option value="Importação de dados">Importação de dados</option>
                                    <option value="Outros">Outros</option>
                                </select>
                            </div>
                            @error('form.problem')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>
                        @else
                        <div class="col-12 col-lg-6 mb-5 mb-md-4 @error('form.role') error-field @enderror">
                            <select class="form-select" aria-label="Área de atuação" wire:model.defer="form.role">
                                <option value="" selected>Área de atuação</option>
                                <option value="Gestão de Projetos">Gestão de Projetos</option>
                                <option value="Recursos Humanos">Recursos Humanos</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Vendas">Vendas</option>
                                <option value="Logística">Logística</option>
                                <option value="Educação">Educação</option>
                                <option value="Finanças">Finanças</option>
                                <option value="Outro">Outro</option>
                            </select>
                            @error('form.role')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>
                        @endif

                        {{-- Forma de contato --}}
                        <div class="col-12 col-md-6 text-center text-md-start mb-4 mb-md-5 pt-md-3">
                            <p class="mb-0">De qual forma prefere que nossa equipe entre em contato?</p>
                        </div>
                        <div class="col-12 col-md-6 mb-5 pt-md-3 @error('form.contact_via') error-field @enderror">
                            <div class="d-flex justify-content-center justify-content-md-start">
                                <div class="form-check me-4">
                                    <input class="form-check-input" type="radio" id="radioWhatsApp" name="contact_via" wire:model.defer="form.contact_via" value="Whatsapp">
                                    <label class="form-check-label" for="radioWhatsApp">Whatsapp</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" id="radioLigacao" name="contact_via" wire:model.defer="form.contact_via" value="Ligação">
                                    <label class="form-check-label" for="radioLigacao">Ligação</label>
                                </div>
                            </div>
                            @error('form.contact_via')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Mensagem --}}
                        @if ($type == 'Help Es')
                        <div class="col-12 col-md-6 text-center text-md-start mb-4 mb-md-5">
                            <p class="text-dark-green mb-1 mb-md-5">
                                <strong>Conte seu problema em poucas palavras:</strong>
                            </p>
                            <p class="mb-0">Explique com clareza os erros, seu objetivo e sua necessidade, seja ela qual for.</p>
                        </div>
                        <div class="col-12 col-md-6 @error('form.message') error-field @enderror mb-5">
                            <textarea name="message" id="message" class="form-control" placeholder="Escreva aqui sua mensagem" aria-label="Escreva aqui sua mensagem" wire:model.defer="form.message" rows="5"></textarea>
                            @error('form.message')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>
                        @endif

                        {{-- Captcha --}}
                        <div class="col-12 col-md mb-4 @error('form.captcha') error-field @enderror">
                            <input id="contact-captcha" type="text" class="form-control" placeholder="Valide o captcha de acordo com a imagem" aria-label="Valide o captcha de acordo com a imagem" wire:model.defer="form.captcha">
                            @error('form.captcha')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- IMG Captcha --}}
                        <div class="col-12 col-md-auto text-center text-md-end mb-4">
                            <img class="captcha-img img-fluid" src="{{ Captcha::src('flat') }}" alt="Captcha">
                        </div>
                    </div>

                    {{-- Enviar --}}
                    <div class="row justify-content-center mt-4">
                        <div class="col-12 text-center">
                            <button class="btn btn-dark-green-to-neon-green px-5" type="submit" onClick="window.scrollTo(0, 0);">
                                <div class="d-flex justify-content-center align-items-center">
                                    Continuar
                                    <div wire:loading class="spinner-border @mobile text-dark-green @elsemobile text-neon-green @endmobile spinner-border-sm mt-1 ms-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </button>
                        </div>

                        <div class="col-12 col-md-10 col-lg-8 text-center mt-4 pt-md-2">
                            <p class="mb-0">Ao informar seus dados e seguir para a próxima etapa, você automaticamente concorda com nossa <a href="{{ route('site.policies.index') }}" target="_blank" class="link-medium-gray"><u>Política de Privacidade</u></a>.</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>


    {{-- ----------------------------------------------- --}}
    {{-- STEP 1.1: TOKEN --}}
    @elseif ($step == 1.1)
    <section class="container pt-5 py-lg-3">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6 text-center">
                <h1 class="fw-normal text-dark-green mb-3">
                    Insira o código de verificação
                </h1>
                <p class="text-medium-gray mb-0 px-md-5">Você recebeu um código no telefone celular informado. Por favor, insira corretamente antes de prosseguir.</p>
            </div>
        </div>

        <div class="row justify-content-center pt-5">
            <div class="col-12 col-md-10 col-lg-8">

                {{-- form: Corrigir número de telefone --}}
                <div>
                    @if (!is_null($client))
                    <div class="d-flex justify-content-center align-items-center flex-column flex-md-row">
                        <p class="mb-0">Código enviado para: <strong>{{ $client->phone }}</strong></p>
                        <button class="btn btn-small-gray mt-3 mt-md-0 ms-md-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseUpdatePhone" aria-expanded="false" aria-controls="collapseUpdatePhone">
                            Corrigir número
                        </button>
                    </div>
                    <div wire:ignore.self class="collapse pt-4" id="collapseUpdatePhone">
                        <form wire:submit.prevent="changeClientPhone" class="form-default">
                            @csrf
                            <div class="row">
                                {{-- Telefone --}}
                                <div class="col-12 col-md-8 col-lg-9 mb-4 @error('form.phone') error-field @enderror">
                                    <div class="input-group">
                                        <span class="input-group-text" id="addon-phone">@include('svg.phone')</span>
                                        <input type="text" class="form-control phone-mask" placeholder="Telefone" aria-label="Telefone" aria-describedby="addon-phone" wire:model.defer="form.phone">
                                    </div>
                                    @error('form.phone')
                                    <div class="error">
                                        <small>{{ $message }}</small>
                                    </div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-4 col-lg-3">
                                    <button class="btn btn-dark-green-to-neon-green w-100" type="submit">
                                        <div class="d-flex justify-content-center align-items-center">
                                            Confirmar
                                            <div wire:loading class="spinner-border @mobile text-dark-green @elsemobile text-neon-green @endmobile spinner-border-sm mt-1 ms-2" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    @endif
                </div>

                {{-- form: token de verificação --}}
                <div class="row justify-content-center pt-5">
                    <div class="col-12 col-lg-8">
                        <form wire:submit.prevent="submitStepOneVerify" class="form-default">
                            @csrf
                            {{-- Token --}}

                            <div class="row justify-content-center">
                                <div class="col-12 col-md-8 mb-4 @error('form.token') error-field @enderror">
                                    <input type="text" class="form-control form-token token-mask" placeholder="000-000" aria-label="000-000" aria-describedby="addon-phone" wire:model.defer="form.token" maxlength="11">
                                    @error('form.token')
                                    <div class="error text-center">
                                        <small>{{ $message }}</small>
                                    </div>
                                    @enderror
                                </div>
                                <div class="col-12 col-md-4">
                                    <button class="btn btn-dark-green-to-neon-green w-100" type="submit" onClick="window.scrollTo(0, 0);">
                                        <div class="d-flex justify-content-center align-items-center">
                                            Confirmar
                                            <div wire:loading class="spinner-border @mobile text-dark-green @elsemobile text-neon-green @endmobile spinner-border-sm mt-1 ms-2" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- reenviar token de verificação --}}
                <div class="row justify-content-center pt-5">
                    <div class="col-12 col-md-10 col-lg-8 text-center">
                        <p class="mb-0">Não recebeu? Reenvie o código em @include('svg.timer') <span id="timer"></span></p>
                    </div>
                    <div class="col-12 text-center mt-4">
                        <button @if (!$showButton) class="btn btn-disabled-gray" disabled  @else class="btn btn-dark-green-to-neon-green" @endif wire:click="resetToken">
                            Reenviar SMS
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </section>


    {{-- ----------------------------------------------- --}}
    {{-- STEP 2: ESCOLHA DO PLANO/CONSULTORIA --}}
    @elseif ($step == 2)
    <section class="container pt-5 py-lg-3">

        {{-- PLANO: Help Es --}}
        @if ($type == 'Help Es')
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7 text-center">
                <h1 class="fw-normal text-dark-green mb-3">
                    De quanto tempo você precisa com um <strong>Especialista Excel Solutions</strong>?
                </h1>
                <p class="text-medium-gray mb-3 px-md-5">
                    Escolha o pacote de minutos que entenda ser necessário para ajudarmos você a resolver os problemas de suas planilhas em Excel.
                </p>
                <p class="text-medium-gray mb-0 px-md-5">
                    Conte com nossa ajuda sempre que precisar!
                </p>
            </div>
        </div>
        <div class="row justify-content-center pt-5">
            <div class="col-12 col-md-10">
                <div class="row justify-content-center">
                    {{-- CONSULTA: 15 minutos --}}
                    <div class="col-12 col-lg-4 mb-5">
                        <div class="card-help-plan">
                            <div class="card-help-header">
                                <h2 class="h3 text-white mb-1">
                                    15 minutos
                                </h2>
                                <p class="text-neon-green fw-medium mb-0">
                                    <u>consulta única</u>
                                </p>
                            </div>
                            <div class="card-help-body">
                                <p class="mb-0">Precisa de ajuda rápida com problemas pontuais? Este é o pacote de minutos perfeito para você conhecer nossos serviços.</p>
                                <hr class="my-4">
                                <p class="mb-0">
                                    Agende sua consulta dentro de <br><strong>48 horas</strong>
                                </p>
                                <hr class="my-4">
                                {{-- valor --}}
                                <h3 class="text-green mb-4 pb-3">
                                    R$ 49,00
                                </h3>
                                <button class="btn btn-dark-green-to-neon-green d-flex justify-content-center align-items-center px-5" wire:click="submitStepTwo('Consulta - 15 Minutos', 15, '49.00')" onClick="window.scrollTo(0, 0);">
                                    Contratar
                                    <div wire:loading wire:target="submitStepTwo" class="spinner-border @mobile text-dark-green @elsemobile text-neon-green @endmobile spinner-border-sm mt-1 ms-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- CONSULTA: 30 minutos --}}
                    <div class="col-12 col-lg-4 mb-5">
                        <div class="card-help-plan">
                            <div class="card-help-header">
                                <h2 class="h3 text-white mb-1">
                                    30 minutos
                                </h2>
                                <p class="text-neon-green fw-medium mb-0">
                                    <u>consulta única</u>
                                </p>
                            </div>
                            <div class="card-help-body">
                                <p class="mb-0">Teremos tempo suficiente para avaliar o contexto dos seus problemas e ajudar você a tomar a melhor decisão para solucioná-lo.</p>
                                <hr class="my-4">
                                <p class="mb-0">
                                    Agende sua consulta dentro de <br><strong>48 horas</strong>
                                </p>
                                <hr class="my-4">
                                {{-- valor --}}
                                <h3 class="text-green mb-4 pb-3">
                                    R$ 90,00
                                </h3>
                                <button class="btn btn-dark-green-to-neon-green d-flex justify-content-center align-items-center px-5" wire:click="submitStepTwo('Consulta - 30 Minutos', 30, '90.00')" onClick="window.scrollTo(0, 0);">
                                    Contratar
                                    <div wire:loading wire:target="submitStepTwo" class="spinner-border @mobile text-dark-green @elsemobile text-neon-green @endmobile spinner-border-sm mt-1 ms-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- CONSULTA: 1 hora --}}
                    <div class="col-12 col-lg-4 mb-5">
                        <div class="card-help-plan">
                            <div class="card-help-header">
                                <h2 class="h3 text-white mb-1">
                                    1 hora
                                </h2>
                                <p class="text-neon-green fw-medium mb-0">
                                    <u>consulta única</u>
                                </p>
                            </div>
                            <div class="card-help-body">
                                <p class="mb-0">Precisa de uma consultoria mais abrangente? Vamos guiá-lo na busca por uma solução mais eficiente.</p>
                                <hr class="my-4">
                                <p class="mb-0">
                                    Agende sua consulta dentro de <br><strong>48 horas</strong>
                                </p>
                                <hr class="my-4">
                                {{-- valor --}}
                                <h3 class="text-green mb-4 pb-3">
                                    R$ 150,00
                                </h3>
                                <button class="btn btn-dark-green-to-neon-green d-flex justify-content-center align-items-center px-5" wire:click="submitStepTwo('Consulta - 1 hora', 60, '150.00')" onClick="window.scrollTo(0, 0);">
                                    Contratar
                                    <div wire:loading wire:target="submitStepTwo" class="spinner-border @mobile text-dark-green @elsemobile text-neon-green @endmobile spinner-border-sm mt-1 ms-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PLANO: Treinamentos --}}
        @else
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7 text-center">
                <h1 class="fw-normal text-dark-green mb-2">
                    Informações do <strong class="fw-bold">Treinamento</strong>
                </h1>
                <p class="h5 text-dark-green mb-4"><strong class="fw-medium">com aulas Ao Vivo Online</strong></p>
                <p class="text-medium-gray mb-0 px-md-5">
                    Descubra como você será capacitado no uso da ferramenta Microsoft Excel para crescer mais rápido profissionalmente.
                </p>
            </div>
        </div>
        <div class="row justify-content-center pt-5">
            <div class="col-12">
                <div class="row justify-content-center">
                    {{-- TREINAMENTO: Profissional --}}
                    <div class="col-12 col-lg-5 mb-5">
                        <div class="card-training-plan">
                            <div class="card-wrap">
                                <div class="card-training-header">
                                    <h2 class="h3 text-white mb-0">
                                        Profissional de Excel
                                    </h2>
                                </div>
                                <div class="card-training-body" id="accordionExample">
                                    <p class="mb-0">
                                        Esse treinamento é composto por 03 níveis evolutivos de aprendizado, que farão de você um Profissional de destaque e melhor remunerado.
                                    </p>
                                    <div class="my-4">
                                        <div class="cell">
                                            <p class="mb-0">05 meses</p>
                                        </div>
                                        <div class="cell">
                                            <p class="mb-0">27 módulos - 09 por Nível</p>
                                        </div>
                                        <div class="cell">
                                            <p class="mb-0">45 horas de Treinamento</p>
                                        </div>
                                        <div class="cell px-1">
                                            <p class="mb-1">Nível 1: Excel Fundamental</p>
                                            <p class="mb-0">
                                                <a data-bs-toggle="collapse" href="#collpNivel1" role="button" aria-expanded="false" aria-controls="collpNivel1" class="link-green collp-arrow collapsed"><strong class="fw-medium">Ver ementa</strong> @include('svg.arrow_right', ['width' => 8])</a>
                                            </p>
                                            <div class="collapse mt-4" id="collpNivel1" data-bs-parent="#accordionExample">
                                                <ul class="text-start">
                                                    <li>Entrada de dados</li>
                                                    <li>Regras matemáticas e ênfase em cálculos percentuais</li>
                                                    <li>Criação de uma planilha</li>
                                                    <li>Estrutura de organização e exibição de dados</li>
                                                    <li>Ferramenta pincel na planilha atual ou em outra da mesma pasta.</li>
                                                    <li>Preencher série de dados texto, número, data e hora – Autopreenchimento</li>
                                                    <li>Aplicação formatação condicional</li>
                                                    <li>Configuração para Impressão</li>
                                                    <li>Conceito e aplicações de referência Relativa e Absoluta</li>
                                                    <li>Funções Excel Fundamental e Função Lógica SE</li>
                                                    <li>Classificação de dados e Auto filtro</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="cell px-1">
                                            <p class="mb-1">Nível 2: Excel Essencial</p>
                                            <p class="mb-0">
                                                <a data-bs-toggle="collapse" href="#collpNivel2" role="button" aria-expanded="false" aria-controls="collpNivel2" class="link-green collp-arrow collapsed"><strong class="fw-medium">Ver ementa</strong> @include('svg.arrow_right', ['width' => 8])</a>
                                            </p>
                                            <div class="collapse mt-4" id="collpNivel2" data-bs-parent="#accordionExample">
                                                <ul class="text-start">
                                                    <li>Boas práticas na organização de dados (Revisão)</li>
                                                    <li>Criação de um Gráfico Básicos</li>
                                                    <li>Funções Lógica SE com aninhamento (várias condições)</li>
                                                    <li>Funções Lógica SE com E / OU / SERRO</li>
                                                    <li>Conceito e aplicações de referência Mista</li>
                                                    <li>Preenchimento relâmpago</li>
                                                    <li>Protegendo dados da planilha e arquivo</li>
                                                    <li>Ferramenta Validação de Dados</li>
                                                    <li>Função SOMASES e Função CONT.SES</li>
                                                    <li>Função de Pesquisa e Referência PROCV e PROCH</li>
                                                    <li>Conceitos gerais de tabela dinâmica</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="cell px-1">
                                            <p class="mb-1">Nível 3: Excel Avançado</p>
                                            <p class="mb-0">
                                                <a data-bs-toggle="collapse" href="#collpNivel3" role="button" aria-expanded="false" aria-controls="collpNivel3" class="link-green collp-arrow collapsed"><strong class="fw-medium">Ver ementa</strong> @include('svg.arrow_right', ['width' => 8])</a>
                                            </p>
                                            <div class="collapse mt-4" id="collpNivel3" data-bs-parent="#accordionExample">
                                                <ul class="text-start">
                                                    <li>Desenvolvendo a habilidade de criar aninhamento para a simplificação de fórmulas e funções extensas</li>
                                                    <li>Trabalhando com o Gerenciador de nomes para intervalos de células</li>
                                                    <li>Função de Pesquisa e Referência PROCV com CORRESP e PROCX (365)</li>
                                                    <li>Criação de gráficos combinados e de eixo duplo</li>
                                                    <li>Criação de gráficos dinâmicos com barra de rolagem</li>
                                                    <li>Desenvolvendo habilidades para aplicar Data e Hora</li>
                                                    <li>Trabalhando com Dias úteis e feriados</li>
                                                    <li>Tabela dinâmica com aplicação de filtros interativos (segmentação de dados)</li>
                                                    <li>Criar gráficos da tabela dinâmica</li>
                                                    <li>Introdução sobre conceitos do Power Query - ETL</li>
                                                    <li>Introdução do Conceitos de Macros (automatização)</li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="cell">
                                            <p class="mb-0">Desenvolvimento de Projetos para fixação do conhecimento</p>
                                        </div>
                                        <div class="cell">
                                            <p class="mb-0">Certificado de Profissional Excel Solutions</p>
                                        </div>
                                        <div class="cell">
                                            <p class="mb-0"><strong>Não cobramos</strong> taxa de matrícula e de material didático</p>
                                        </div>
                                    </div>
                                    <p class="text-dark-green fw-semibold mb-0">
                                        de <span class="text-line">R$ 378,00</span> por
                                    </p>
                                    <h3 class="text-green fw-semibold mb-4 pb-3">
                                        R$ 320,00/mês
                                    </h3>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center mt-5">
                                <button class="btn btn-dark-green-to-neon-green d-flex justify-content-center align-items-center px-5" wire:click="submitStepTwo('Treinamento - Profissional', 60, '320.00')" onClick="window.scrollTo(0, 0);">
                                    Começar Agora
                                    <div wire:loading wire:target="submitStepTwo" class="spinner-border @mobile text-dark-green @elsemobile text-neon-green @endmobile spinner-border-sm mt-1 ms-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        @endif

    </section>


    {{-- ----------------------------------------------- --}}
    {{-- STEP 3: CHECKOUT TRANSPARENTE --}}
    @elseif ($step == 3)
    <section class="container pt-5 py-lg-3">

        @if ($type == 'Help Es')
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6 text-center">
                <a wire:click="$set('step', 2)" class="link-green d-flex align-items-center justify-content-center mb-3">
                    <span class="swiper-btn-prev me-2">@include('svg.arrow_right', ['width' => 8])</span>
                    Escolher outro pacote
                </a>
                <h1 class="fw-normal text-dark-green mb-3">
                    Contratação - <i>Help</i><strong class="fw-bold">ES</strong>
                </h1>
                <p class="text-medium-gray mb-0 px-md-5">
                    Preencha os campos abaixo com os dados do pagamento para prosseguir com a contratação do HelpEs.
                </p>
            </div>
        </div>
        @else
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 col-xl-6 text-center">
                <h1 class="fw-normal text-dark-green mb-3">
                    Contratação do <strong class="fw-bold">Treinamento</strong>
                </h1>
                <p class="text-medium-gray mb-0 px-md-5">
                    Preencha os campos abaixo como os dados para pagamento e agendamento da <strong>1ª AULA GRÁTIS</strong>.
                </p>
                <div class="row justify-content-center mt-5 mb-3">
                    <div class="col-12 col-xl-8">
                        <div class="card-training-plan">
                            <div class="card-wrap">
                                <div class="card-training-header py-3">
                                    <h2 class="h3 text-white mb-1">
                                        <strong>Profissional de Excel </strong>
                                    </h2>
                                    <p class="h5 text-white mb-0"><small>Duração 05 meses*</small></p>
                                </div>
                                <div class="card-training-body">
                                    <p class="mb-3">
                                        Esteja pronto para resolver tarefas usando fórmulas e funções do Excel. Esse treinamento é o inicio da sua nova carreira profissional.
                                    </p>
                                    <p class="mb-0">
                                        <small>*Após a data da contratação, você terá direito ao cancelamento em até 7 dias.</small>
                                    </p>
                                    <p class="text-dark-green fw-semibold mb-0 mt-4">
                                        de <span class="text-line">R$ 378,00</span> por
                                    </p>
                                    <h3 class="text-green fw-semibold mb-3">
                                        R$ 320,00/mês
                                    </h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- FORMULÁRIO DE PAGAMENTO --}}
        <div class="row justify-content-center pt-5">
            <div class="col-12 col-md-10">
                {{-- <form wire:submit.prevent="submitStepThreeTraining('Treinamento - Profissional', 60, '320.00')" class="form-default"> --}}
                <form wire:submit.prevent="submitStepThree" class="form-default">
                    @csrf
                    <div class="row">

                        {{-- Número do cartão --}}
                        <div class="col-12 col-lg-8 mb-4 @error('card.number') error-field @enderror">
                            <label class="mb-2" for="card_number">Número do cartão</label>
                            <input id="card_number" type="text" class="form-control card-mask" placeholder="0000 0000 0000 0000" aria-label="0000 0000 0000 0000" wire:model.defer="card.number" tabindex="1">
                            @error('card.number')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Número do cartão --}}
                        <div class="col-12 col-lg-4 mb-4 @error('card.label') error-field @enderror">
                            <label class="mb-2" for="label">Bandeira do cartão</label>
                            <select class="form-select" wire:model.defer="card.label" tabindex="2">
                                <option value="">Escolher a bandeira </option>
                                <option value="visa">Visa</option>
                                <option value="mastercard">Mastercard</option>
                                <option value="hipercard">Hipercard</option>
                                <option value="discover">Discover</option>
                                <option value="diners">Diners</option>
                                <option value="amex">Amex</option>
                                <option value="elo">Elo</option>
                                <option value="jcb">JCB</option>
                                <option value="cabal">Cabal</option>
                                <option value="unionpay">UnionPay</option>
                            </select>
                            @error('card.label')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Nome --}}
                        <div class="col-12 mb-4 @error('card.holder_name') error-field @enderror">
                            <label class="mb-2" for="card_holder_name">Nome indicado no cartão</label>
                            <input id="card_holder_name" type="text" class="form-control text-uppercase" placeholder="Nome" aria-label="Nome" wire:model.defer="card.holder_name" tabindex="3">
                            @error('card.holder_name')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Mês --}}
                        <div class="col-6 col-lg-3 mb-4 @error('card.exp_month') error-field @enderror">
                            <label class="mb-2" for="card_exp_month">Mês da validade</label>
                            <input id="card_exp_month" type="number" class="form-control expire-mask" placeholder="MM" aria-label="MM" wire:model.defer="card.exp_month" tabindex="4">
                            @error('card.exp_month')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Ano --}}
                        <div class="col-6 col-lg-3 mb-4 @error('card.exp_year') error-field @enderror">
                            <label class="mb-2" for="card_exp_year">Ano da validade</label>
                            <input id="card_exp_year" type="number" class="form-control expire-mask" placeholder="AA" aria-label="AA" wire:model.defer="card.exp_year" tabindex="5">
                            @error('card.exp_year')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- CVV --}}
                        <div class="col-12 col-lg-6 mb-4 @error('card.cvv') error-field @enderror">
                            <label class="mb-2" for="card_cvv">CVV</label>
                            <input id="card_cvv" type="text" class="form-control cvv-mask" placeholder="000" aria-label="000" wire:model.defer="card.cvv" tabindex="6">
                            @error('card.cvv')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                    </div>

                    {{-- ENDEREÇO DE COBRANÇA --}}
                    <div class="row mt-3">

                        <div class="col-12">
                            <p class="mb-3">
                                <strong>ENDEREÇO DE COBRANÇA</strong>
                            </p>
                        </div>

                        {{-- CEP --}}
                        <div class="col-12 mb-4 @error('card.zip_code') error-field @enderror">
                            <label class="mb-2" for="card_zip_code">
                                CEP
                                <div wire:loading wire:target="card.zip_code" class="spinner-border text-neon-green spinner-border-sm ms-1" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </label>
                            <input id="card_zip_code" type="text" class="form-control cep-mask" placeholder="00000-000" aria-label="00000-000" wire:model.lazy="card.zip_code" tabindex="7">
                            @error('card.zip_code')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Logradouro --}}
                        <div class="col-12 col-lg-8 mb-4 @error('card.adress') error-field @enderror">
                            <label class="mb-2" for="card_adress">Logradouro</label>
                            <input id="card_adress" type="text" class="form-control" placeholder="Logradouro" aria-label="Logradouro" wire:model.defer="card.adress" tabindex="9">
                            @error('card.adress')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Número --}}
                        <div class="col-12 col-lg-4 mb-4 @error('card.adress_number') error-field @enderror">
                            <label class="mb-2" for="card_adress_number">Número</label>
                            <input id="card_adress_number" type="text" class="form-control" placeholder="Número" aria-label="Número" wire:model.defer="card.adress_number" tabindex="8">
                            @error('card.adress_number')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Bairro --}}
                        <div class="col-12 col-lg-6 mb-4 @error('card.neighborhood') error-field @enderror">
                            <label class="mb-2" for="card_neighborhood">Bairro</label>
                            <input id="card_neighborhood" type="text" class="form-control" placeholder="Bairro" aria-label="Bairro" wire:model.defer="card.neighborhood" tabindex="10">
                            @error('card.neighborhood')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Complemento --}}
                        <div class="col-12 col-lg-6 mb-4 @error('card.complement') error-field @enderror">
                            <label class="mb-2" for="card_complement">Complemento</label>
                            <input id="card_complement" type="text" class="form-control" placeholder="Complemento" aria-label="Complemento" wire:model.defer="card.complement" tabindex="11">
                            @error('card.complement')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Estado --}}
                        <div class="col-12 col-lg-6 mb-4 @error('card.state') error-field @enderror">
                            <label class="mb-2" for="card_state">Estado</label>
                            <select name="card_state" id="card_state" class="form-select" wire:model.defer="card.state" tabindex="12">
                                <option value="">Selecionar estado</option>
                                <option value="AC">Acre</option>
                                <option value="AL">Alagoas</option>
                                <option value="AP">Amapá</option>
                                <option value="AM">Amazonas</option>
                                <option value="BA">Bahia</option>
                                <option value="CE">Ceará</option>
                                <option value="DF">Distrito Federal</option>
                                <option value="ES">Espírito Santo</option>
                                <option value="GO">Goiás</option>
                                <option value="MA">Maranhão</option>
                                <option value="MT">Mato Grosso</option>
                                <option value="MS">Mato Grosso do Sul</option>
                                <option value="MG">Minas Gerais</option>
                                <option value="PA">Pará</option>
                                <option value="PB">Paraíba</option>
                                <option value="PR">Paraná</option>
                                <option value="PE">Pernambuco</option>
                                <option value="PI">Piauí</option>
                                <option value="RJ">Rio de Janeiro</option>
                                <option value="RN">Rio Grande do Norte</option>
                                <option value="RS">Rio Grande do Sul</option>
                                <option value="RO">Rondônia</option>
                                <option value="RR">Roraima</option>
                                <option value="SC">Santa Catarina</option>
                                <option value="SP">São Paulo</option>
                                <option value="SE">Sergipe</option>
                                <option value="TO">Tocantins</option>
                            </select>
                            @error('card.state')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Cidade --}}
                        <div class="col-12 col-lg-6 mb-4 @error('card.city') error-field @enderror">
                            <label class="mb-2" for="card_city">Cidade</label>
                            <input id="card_city" type="text" class="form-control" placeholder="Cidade" aria-label="Cidade" wire:model.defer="card.city" tabindex="13">
                            @error('card.city')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Tipo de documento --}}
                        <div class="col-12 col-lg-4 mb-4 @error('card.document_type') error-field @enderror">
                            <label class="mb-2" for="card_document_type">Tipo de documento</label>
                            <select name="card_document_type" id="card_document_type" class="form-select" wire:model.debounce="card.document_type" tabindex="14">
                                <option value="CPF">CPF</option>
                                <option value="CNPJ">CNPJ</option>
                            </select>
                            @error('card.document_type')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                        {{-- Número de documento --}}
                        <div class="col-12 col-lg-8 mb-4 @error('card.document') error-field @enderror">
                            <label class="mb-2" for="card_document">Número do documento</label>
                            @if (isset($card['document_type']) && $card['document_type'] == 'CPF')
                            <input id="card_document" type="text" class="form-control cpf-mask" placeholder="000.000.000-00" aria-label="000.000.000-00" wire:model.defer="card.document" tabindex="15">
                            @else
                            <input id="card_document" type="text" class="form-control cnpj-mask" placeholder="00.000.000/0000-00" aria-label="00.000.000/0000-00" wire:model.defer="card.document" tabindex="15">
                            @endif
                            @error('card.document')
                            <div class="error">
                                <small>{{ $message }}</small>
                            </div>
                            @enderror
                        </div>

                    </div>

                    {{-- Enviar --}}
                    <div class="row justify-content-center mt-4">
                        <div class="col-12 text-center">
                            <button class="btn btn-dark-green-to-neon-green px-5" type="submit">
                                <div class="d-flex justify-content-center align-items-center">
                                    @if ($type == 'Help Es')
                                    Confirmar compra
                                    @else
                                    Confirmar contratação
                                    @endif
                                    <div wire:loading class="spinner-border @mobile text-dark-green @elsemobile text-neon-green @endmobile spinner-border-sm mt-1 ms-2" role="status">
                                        <span class="visually-hidden">Loading...</span>
                                    </div>
                                </div>
                            </button>
                        </div>

                        <div class="col-12 col-md-10 col-lg-8 text-center mt-4 pt-md-2">
                            <p class="mb-0">Ao informar seus dados e seguir para a próxima etapa, você automaticamente concorda com nossa <a href="{{ route('site.policies.index') }}" target="_blank" class="link-medium-gray"><u>Política de Privacidade</u></a>.</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>


    </section>
    @endif

</div>

@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script>
    window.onload = function() {
        Livewire.emit('dispatchPageDataLayer', 'checkout_treinamentos_cadastro_1', 'checkout_helpes_cadastro_1');
    }
    $('.selectpicker').selectpicker();

    function timer(duration, display) {
        var timer = duration, minutes, seconds;
        let interval;
        interval = setInterval(function () {
            minutes = parseInt(timer / 60, 10);
            seconds = parseInt(timer % 60, 10);

            minutes = minutes < 10 ? "0" + minutes : minutes;
            seconds = seconds < 10 ? "0" + seconds : seconds;

            display.textContent = minutes + ":" + seconds;

            if (--timer < 0) {
                clearInterval(interval);
            }
        }, 1000);
    }

    function startTimer(duration, display) {
        var threeMinutes = 60 * 3,
        display = document.querySelector('#timer');
        timer(threeMinutes, display);

        let secondsPassed = 0;
        setInterval(function() {
            secondsPassed++;
            if (secondsPassed == threeMinutes) {
                @this.set('showButton', true);
            }
        }, 1000);
    }

    document.addEventListener("refresh-masks", function(){
        $('.phone-mask').mask('(00) 0 0000-0000');
        $('.token-mask').mask('000-000');
        $('.card-mask').mask('0000 0000 0000 0000');
        $('.expire-mask').mask('00');
        $('.cvv-mask').mask('000');
        $('.cep-mask').mask('00000-000');
        $('.cpf-mask').mask('000.000.000-00');
        $('.cnpj-mask').mask('00.000.000/0000-00');
        // $('.selectpicker').selectpicker();
    });

    document.addEventListener("form-updated-phone", function(){
        Swal.fire({
            title: "Telefone atualizado com sucesso",
            text: "O número do seu telefone foi atualizado com sucesso! O código de verificação foi enviado novamente para o novo número.",
            icon: "success",
        });
        $('#collapseUpdatePhone').collapse('hide');
    });

    document.addEventListener("start-countdown", function(){
        startTimer()
    });

    document.addEventListener("payment-error", function(){
        Swal.fire({
            title: "Erro ao processar pagamento",
            text: "Houve um erro ao processar o pagamento, tente novamente mais tarde.",
            icon: "error",
        });
    });

    document.addEventListener("payment-error-card", function(){
        Swal.fire({
            title: "Erro ao processar pagamento",
            text: "Houve um erro ao processar o pagamento, verifique se as informações estão corretas ou tente novamente mais tarde.",
            icon: "error",
        });
    });

    document.addEventListener("token-error", function(){
        Swal.fire({
            title: event.detail.title,
            text: event.detail.message,
            icon: "error",
        });
    });

    document.addEventListener('goTo', event => {
        window.open(event.detail.url, "_blank");
    });

    // document.quer.addEventListener('click')

</script>
@endpush
