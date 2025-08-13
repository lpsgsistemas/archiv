<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @getFavicon

    {!! SEOMeta::generate() !!}
    {!! OpenGraph::generate() !!}
    {!! Twitter::generate() !!}
    {!! JsonLd::generate() !!}

    @loadCSS
    @stack('css')
    @livewireStyles

    @gtmScript


</head>

<body class="template-{{ $view_name }}">
    @gtmFrame

    @loadHeader
    <main>
        @yield('content')
    </main>
    @loadFooter

    @loadJS
    @livewireScripts
    @stack('js')

    @flashMessages

    @pushDataLayer(['page' => $view_name])
</body>

</html>
