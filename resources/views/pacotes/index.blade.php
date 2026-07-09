@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 class="fw-black text-magic m-0">Pacotes Promocionais</h2>
    @auth
        @if(Auth::user()->hasGerencia())
            <a href="{{ route('pacotes.create') }}" class="btn btn-park-primary shadow-sm"><i class="fa-solid fa-plus me-2"></i> Novo Pacote</a>
        @endif
    @endauth
</div>

<div class="row g-4">
    @foreach($pacotes as $pacote)
        <div class="col-md-6 col-lg-4">
            <div class="park-card h-100 p-0 text-center">
                <div style="height: 150px; background: linear-gradient(135deg, var(--park-magic), var(--park-sky)); border-radius: 24px 24px 0 0; display:flex; align-items:center; justify-content:center;">
                    <i class="fa-solid fa-gift fa-4x text-white"></i>
                </div>
                <div class="p-4">
                    <h4 class="fw-bold text-dark mb-2">{{ $pacote->nome_pacote }}</h4>
                    <h3 class="text-park-primary fw-black mb-3">R$ {{ number_format($pacote->valor_pacote, 2, ',', '.') }}</h3>
                    
                    <p class="text-muted small"><strong>Inclusos:</strong></p>
                    <ul class="list-unstyled text-muted small mb-3">
                        @foreach($pacote->ingressos as $ingresso)
                            <li><i class="fa-solid fa-check text-success me-1"></i> {{ $ingresso->tipo_ingresso }} (Qtd: {{ $ingresso->pivot->quantidade_ing }})</li>
                        @endforeach
                    </ul>
                    
                    @auth
                        @if(Auth::user()->hasGerencia())
                            <div class="d-flex gap-2 justify-content-center mt-3 border-top pt-3">
                                <a href="{{ route('pacotes.edit', $pacote) }}" class="btn btn-sm btn-park-outline">Editar</a>
                                <form action="{{ route('pacotes.destroy', $pacote) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger rounded-pill px-3 fw-bold" onclick="return confirm('Excluir pacote?')">Excluir</button>
                                </form>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
