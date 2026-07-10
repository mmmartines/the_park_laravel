@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 class="fw-black text-magic m-0">Atrações do Parque</h2>
    @auth
        @if(Auth::user()->hasGerencia())
            <a href="{{ route('brinquedos.create') }}" class="btn btn-park-primary shadow-sm"><i class="fa-solid fa-plus me-2"></i> Nova Atração</a>
        @endif
    @endauth
</div>

<div class="row g-4">
    @forelse($brinquedos as $brinquedo)
        <div class="col-md-6 col-lg-4">
            <div class="park-card h-100 p-0 text-center">
                @if($brinquedo->imagem_brinquedo)
                    <img src="{{ asset('storage/' . $brinquedo->imagem_brinquedo) }}" class="img-fluid" style="height: 200px; width: 100%; object-fit: cover; border-radius: 20px 20px 0 0;" alt="{{ $brinquedo->nome_brinquedo }}">
                @else
                    <div style="height: 200px; background: #E8EDF2; border-radius: 20px 20px 0 0; display:flex; align-items:center; justify-content:center;">
                        <i class="fa-solid fa-roller-coaster fa-4x text-muted opacity-50"></i>
                    </div>
                @endif
                <div class="p-4">
                    <h4 class="fw-bold text-dark mb-2">{{ $brinquedo->nome_brinquedo }}</h4>
                    <p class="text-muted small mb-3">
                        <i class="fa-solid fa-clock me-1 text-sky"></i> Sessão: {{ $brinquedo->sessao_brinquedo }} min <br>
                        <i class="fa-solid fa-users me-1 text-primary"></i> Capacidade: {{ $brinquedo->capacidade_brinquedo }}
                    </p>
                    
                    @auth
                        @if(Auth::user()->hasGerencia())
                            <div class="d-flex gap-2 justify-content-center mt-3">
                                <a href="{{ route('brinquedos.edit', $brinquedo) }}" class="btn btn-sm btn-park-outline">Editar</a>
                                <form action="{{ route('brinquedos.destroy', $brinquedo) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold" onclick="confirmDelete(this, 'Excluir atração?')">Excluir</button>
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
                <h4 class="text-muted fw-bold">Nenhuma atração cadastrada</h4>
                <p class="text-muted mb-0">Quando novas atrações forem adicionadas, elas aparecerão aqui.</p>
            </div>
        </div>
    @endforelse
</div>
@endsection
