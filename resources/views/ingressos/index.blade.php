@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 class="fw-black text-magic m-0"><i class="fa-solid fa-tags me-2"></i> Ingressos Disponíveis</h2>
    @auth
        @if(Auth::user()->hasGerencia())
            <a href="{{ route('ingressos.create') }}" class="btn btn-park-primary shadow-sm"><i class="fa-solid fa-plus me-2"></i> Novo Ingresso</a>
        @endif
    @endauth
</div>

<div class="row g-4">
    @foreach($ingressos as $ingresso)
        <div class="col-md-6 col-lg-4">
            <div class="park-card h-100 p-0 text-center">
                <div style="height: 120px; background: linear-gradient(135deg, var(--park-accent), var(--park-primary)); border-radius: 24px 24px 0 0; display:flex; align-items:center; justify-content:center;">
                    <i class="fa-solid fa-ticket fa-3x text-white"></i>
                </div>
                <div class="p-4">
                    <h4 class="fw-bold text-dark mb-2">{{ $ingresso->tipo_ingresso }}</h4>
                    <h3 class="text-park-primary fw-black mb-3">R$ {{ number_format($ingresso->valor_ingresso, 2, ',', '.') }}</h3>
                    
                    <p class="text-muted small mb-0">
                        @if($ingresso->ativa_ingresso)
                            <span class="text-success fw-bold"><i class="fa-solid fa-check-circle me-1"></i> Ativo para vendas</span>
                        @else
                            <span class="text-danger fw-bold"><i class="fa-solid fa-times-circle me-1"></i> Indisponível</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
