@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h1 class="fw-black text-primary mb-1"><i class="fa-solid fa-gift me-2 text-magic"></i> Pacotes</h1>
            <p class="text-muted fw-bold mb-0">Garanta diversão completa com nossos pacotes especiais</p>
        </div>
        <a href="{{ route('carrinho.index') }}" class="btn btn-gradient rounded-pill px-4">
            <i class="fa-solid fa-cart-shopping me-2"></i> Ir para o Carrinho
        </a>
    </div>

    <div class="row g-4">
        @foreach($pacotes as $pacote)
        <div class="col-md-6 col-lg-4">
            <div class="park-card h-100 d-flex flex-column border-0" style="background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); border-top: 5px solid var(--park-primary) !important;">
                <div class="text-center mb-3 pt-2">
                    <i class="fa-solid fa-ticket fa-3x text-magic mb-2"></i>
                    <h3 class="fw-black mb-0 text-dark">{{ $pacote->nome_pacote }}</h3>
                    <h4 class="text-success fw-bold mt-2">R$ {{ number_format($pacote->valor_pacote, 2, ',', '.') }}</h4>
                </div>
                
                <div class="flex-grow-1 px-3">
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> {{ $pacote->quantidade_ingresso }} Acessos</li>
                        @if(empty($pacote->dias_semana))
                            <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> Todos os dias</li>
                        @else
                            <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> Dias Específicos</li>
                        @endif
                        @if($pacote->brinquedos->count() > 0)
                            <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> Válido para {{ $pacote->brinquedos->count() }} atrações específicas</li>
                        @else
                            <li class="mb-2"><i class="fa-solid fa-check text-success me-2"></i> Válido para todas as atrações</li>
                        @endif
                    </ul>
                    
                    <div class="alert alert-warning py-2 px-3 mt-3 mb-0" style="font-size: 0.8rem;">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> O acesso aos brinquedos está sujeito a disponibilidade no dia.
                    </div>
                </div>
                
                <hr>
                
                <form action="{{ route('carrinho.add') }}" method="POST" class="mt-auto">
                    @csrf
                    <input type="hidden" name="tipo" value="pacote">
                    <input type="hidden" name="id" value="{{ $pacote->id_pacote }}">
                    
                    <div class="d-flex gap-2">
                        <div class="input-group" style="width: 140px;">
                            <span class="input-group-text bg-white">Qtd</span>
                            <input type="number" name="quantidade" class="form-control bg-white" value="1" min="1" max="10">
                        </div>
                        <button type="submit" class="btn btn-primary flex-grow-1 fw-bold">
                            <i class="fa-solid fa-cart-plus me-1"></i> Comprar
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endforeach
        
        @if($pacotes->isEmpty())
        <div class="col-12 text-center py-5">
            <div class="text-muted">
                <i class="fa-solid fa-box-open fa-4x mb-3 opacity-25"></i>
                <h4 class="fw-bold">Nenhum pacote disponível no momento.</h4>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
