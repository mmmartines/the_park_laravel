@extends('layouts.app')

@section('content')
<div class="hero-magical text-center mb-5 shadow-sm">
    <div class="container position-relative z-1">
        <h1 class="display-3 fw-black text-magic mb-3">Bem-vindo ao The Park!</h1>
        <p class="lead text-muted fw-bold mb-4">Descubra um mundo de magia, adrenalina e muita diversão.</p>
        <div class="d-flex justify-content-center gap-3">
            <a href="{{ route('brinquedos.index') }}" class="btn btn-park-primary btn-lg rounded-pill px-5 shadow-lg">Ver Atrações</a>
            <a href="{{ route('vendas.create') }}" class="btn btn-park-outline btn-lg rounded-pill px-5 bg-white shadow-sm">Comprar Ingressos</a>
        </div>
    </div>
</div>

<div class="row text-center mt-5 g-4">
    <div class="col-md-4">
        <div class="park-card h-100 p-5">
            <div class="text-magic mb-3">
                <i class="fa-solid fa-wand-magic-sparkles fa-3x"></i>
            </div>
            <h4 class="fw-bold">Magia Pura</h4>
            <p class="text-muted small">Atrações temáticas que transportam você para outro universo.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="park-card h-100 p-5">
            <div class="text-primary mb-3">
                <i class="fa-solid fa-roller-coaster fa-3x"></i>
            </div>
            <h4 class="fw-bold">Adrenalina</h4>
            <p class="text-muted small">Montanhas-russas e brinquedos radicais para quem tem coragem.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="park-card h-100 p-5">
            <div class="text-warning mb-3">
                <i class="fa-solid fa-face-smile-beam fa-3x"></i>
            </div>
            <h4 class="fw-bold">Diversão em Família</h4>
            <p class="text-muted small">Espaços dedicados para as crianças e toda a família aproveitarem juntos.</p>
        </div>
    </div>
</div>
@endsection
