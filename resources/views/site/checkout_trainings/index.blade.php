@extends('site.layout.app')

@section('content')
    @livewire('site.component.checkout.index', ['type' => $type])
@endsection
