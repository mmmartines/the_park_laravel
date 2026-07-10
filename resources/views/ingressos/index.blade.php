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
    @forelse($ingressos as $ingresso)
        <div class="col-md-6 col-lg-4">
            <div class="park-card h-100 p-0 text-center">
                <div style="height: 120px; background: linear-gradient(135deg, var(--park-accent), var(--park-primary)); border-radius: 20px 20px 0 0; display:flex; align-items:center; justify-content:center;">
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
                    
                    @auth
                        @if(Auth::user()->hasGerencia())
                            <div class="d-flex gap-2 justify-content-center align-items-center mt-3 border-top pt-3">
                                <a href="{{ route('ingressos.edit', $ingresso) }}" class="btn btn-sm btn-park-outline rounded-pill px-3 fw-bold">Editar</a>
                                <form action="{{ route('ingressos.destroy', $ingresso) }}" method="POST" class="m-0">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold" onclick="confirmDelete(this, 'Excluir ingresso?')">Excluir</button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="park-card text-center py-5">
                <i class="fa-solid fa-folder-open text-muted opacity-50 mb-3" style="font-size: 4rem;"></i>
                <h4 class="text-muted fw-bold">Nenhum ingresso cadastrado</h4>
                <p class="text-muted mb-0">Quando novos ingressos forem criados, eles aparecerão aqui.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
