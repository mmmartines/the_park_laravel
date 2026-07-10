@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h1 class="fw-black text-primary mb-1"><i class="fa-solid fa-wand-magic-sparkles me-2 text-magic"></i> Atrações</h1>
            <p class="text-muted fw-bold mb-0">Compre ingressos avulsos para suas atrações favoritas</p>
        </div>
        <a href="{{ route('carrinho.index') }}" class="btn btn-gradient rounded-pill px-4">
            <i class="fa-solid fa-cart-shopping me-2"></i> Ir para o Carrinho
        </a>
    </div>

    <div class="row g-4">
        @foreach($brinquedos as $brinquedo)
        <div class="col-md-6 col-lg-4">
            <div class="park-card h-100 d-flex flex-column">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-magic-light p-3 rounded-circle me-3">
                        <i class="fa-solid fa-rocket fs-3 text-magic"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0 text-dark">{{ $brinquedo->nome_brinquedo }}</h4>
                        <span class="badge bg-secondary">Capacidade: {{ $brinquedo->capacidade_brinquedo }}</span>
                    </div>
                </div>
                
                <p class="text-muted flex-grow-1">
                    Atração emocionante com {{ $brinquedo->sessao_brinquedo }} minutos de duração. 
                </p>
                
                <hr>
                
                <form action="{{ route('carrinho.add') }}" method="POST" class="mt-auto">
                    @csrf
                    <input type="hidden" name="tipo" value="atracao">
                    <input type="hidden" name="id" value="{{ $brinquedo->id_brinquedo }}">
                    
                    <div class="d-flex gap-2">
                        <div class="input-group" style="width: 140px;">
                            <span class="input-group-text bg-light border-0">Qtd</span>
                            <input type="number" name="quantidade" class="form-control bg-light border-0" value="1" min="1" max="10">
                        </div>
                        <button type="submit" class="btn btn-outline-primary flex-grow-1 fw-bold">
                            <i class="fa-solid fa-cart-plus me-1"></i> Adicionar
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endforeach
        
        @if($brinquedos->isEmpty())
        <div class="col-12 text-center py-5">
            <div class="text-muted">
                <i class="fa-solid fa-ghost fa-4x mb-3 opacity-25"></i>
                <h4 class="fw-bold">Nenhuma atração disponível no momento.</h4>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
