<header class="container-fluid bg-white fixed-top px-0">
    <div class="container py-3 py-md-4">
        {{-- Menu para as páginas de checkout --}}
        @if (Route::currentRouteName() == 'site.checkout_help_es.index' || Route::currentRouteName() == 'site.checkout_trainings.index')
        <div class="row align-items-center justify-content-center justify-content-md-between">
            <div class="col-auto">
                <a href="{{ Route::currentRouteName() == 'site.checkout_help_es.index' ? route('site.help_es.index') : route('site.trainings.index') }}">@include('svg.logo-excel_solutions', ['width' => '150'])</a>
            </div>
            <div class="col-auto d-none d-md-block text-end">
                <p class="text-dark-green d-flex align-items-center mb-0">
                    @include('svg.lock') <strong class="ms-2">Ambiente 100% seguro</strong>
                </p>
            </div>
        </div>
        {{-- Menu para as páginas estáticas --}}
        @elseif (Route::currentRouteName() == 'site.appointments.index')
        <div class="row align-items-center justify-content-center justify-content-md-between">
            <div class="col-auto">
                <a href="{{ route('site.help_es.index') }}">@include('svg.logo-excel_solutions', ['width' => '150'])</a>
            </div>
            <div class="col-auto d-none d-md-block text-end">
                <p class="text-dark-green d-flex align-items-center mb-0">
                    @include('svg.lock') <strong class="ms-2">Ambiente 100% seguro</strong>
                </p>
            </div>
        </div>
        {{-- Menu para as páginas estáticas --}}
        @else
        <div class="row justify-content-center">
            <div class="col-auto">
                <a href="{{ Route::currentRouteName() == 'site.help_es.index' ? route('site.help_es.index') : route('site.trainings.index') }}">@include('svg.logo-excel_solutions', ['width' => '150'])</a>
            </div>
        </div>
        @endif
    </div>
</header>
