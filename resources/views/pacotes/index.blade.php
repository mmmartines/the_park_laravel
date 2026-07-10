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
    @forelse($pacotes as $pacote)
        <div class="col-md-6 col-lg-4">
            <div class="park-card h-100 p-0 text-center">
                <div style="height: 150px; background: linear-gradient(135deg, var(--park-magic), var(--park-sky)); border-radius: 20px 20px 0 0; display:flex; align-items:center; justify-content:center;">
                    <i class="fa-solid fa-gift fa-4x text-white"></i>
                </div>
                <div class="p-4">
                    <h4 class="fw-bold text-dark mb-2">{{ $pacote->nome_pacote }}</h4>
                    <h3 class="text-park-primary fw-black mb-3">R$ {{ number_format($pacote->valor_pacote, 2, ',', '.') }}</h3>
                    
                    <p class="text-muted small"><strong>Regras de Uso:</strong></p>
                    <ul class="list-unstyled text-muted small mb-3 text-start px-3">
                        <li><i class="fa-solid fa-ticket text-primary me-2"></i> {{ $pacote->quantidade_ingresso }} Acessos</li>
                        @if(!empty($pacote->dias_semana))
                            @php
                                $dias = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
                                $nomesDias = array_map(function($d) use ($dias) { return $dias[$d]; }, $pacote->dias_semana);
                            @endphp
                            <li><i class="fa-solid fa-calendar-day text-warning me-2"></i> Somente: {{ implode(', ', $nomesDias) }}</li>
                        @else
                            <li><i class="fa-solid fa-calendar-check text-success me-2"></i> Todos os dias</li>
                        @endif
                        
                        @if($pacote->brinquedos->count() > 0)
                            <li><i class="fa-solid fa-wand-magic-sparkles text-magic me-2"></i> Válido para:
                                <ul class="mb-0 mt-1">
                                    @foreach($pacote->brinquedos as $b)
                                        <li>{{ $b->nome_brinquedo }}</li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            <li><i class="fa-solid fa-wand-magic-sparkles text-magic me-2"></i> Todas as atrações</li>
                        @endif
                    </ul>
                    
                    @auth
                        @if(Auth::user()->hasGerencia())
                            <div class="d-flex gap-2 justify-content-center align-items-center mt-3 border-top pt-3">
                                <a href="{{ route('pacotes.edit', $pacote) }}" class="btn btn-sm btn-park-outline rounded-pill px-3 fw-bold">Editar</a>
                                <form action="{{ route('pacotes.destroy', $pacote) }}" method="POST" class="m-0">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold" onclick="confirmDelete(this, 'Excluir pacote?')">Excluir</button>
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
                <h4 class="text-muted fw-bold">Nenhum pacote cadastrado</h4>
                <p class="text-muted mb-0">Quando novos pacotes forem criados, eles aparecerão aqui.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
