@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center mb-4">
        <i class="fa-solid fa-bag-shopping fa-2x text-primary me-3"></i>
        <h2 class="fw-black text-dark mb-0">Minhas Compras</h2>
    </div>

    <!-- Filters -->
    <div class="park-card mb-4">
        <form method="GET" action="{{ route('loja.compras') }}" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold small">Status</label>
                <select name="status" class="form-select">
                    <option value="">Todos</option>
                    <option value="Aprovada" {{ request('status') == 'Aprovada' ? 'selected' : '' }}>Aprovada</option>
                    <option value="Pendente" {{ request('status') == 'Pendente' ? 'selected' : '' }}>Pendente</option>
                    <option value="Cancelada" {{ request('status') == 'Cancelada' ? 'selected' : '' }}>Cancelada</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Data Inicial</label>
                <input type="date" name="data_inicio" class="form-control" value="{{ request('data_inicio') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Data Final</label>
                <input type="date" name="data_fim" class="form-control" value="{{ request('data_fim') }}">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <div class="flex-grow-1">
                    <label class="form-label fw-bold small">Ordem</label>
                    <select name="ordem" class="form-select">
                        <option value="desc" {{ request('ordem') == 'desc' ? 'selected' : '' }}>Mais recentes</option>
                        <option value="asc" {{ request('ordem') == 'asc' ? 'selected' : '' }}>Mais antigos</option>
                    </select>
                </div>
                <div class="mb-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary h-100 px-3"><i class="fa-solid fa-filter"></i></button>
                    <a href="{{ route('loja.compras') }}" class="btn btn-light border h-100 px-3 ms-1" title="Limpar Filtros"><i class="fa-solid fa-xmark"></i></a>
                </div>
            </div>
        </form>
    </div>

    <!-- List of Purchases -->
    <div class="row g-4">
        @foreach($vendas as $venda)
        <div class="col-12">
            <div class="park-card">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 pb-3 border-bottom border-light">
                    <div>
                        <span class="badge bg-primary rounded-pill mb-1">Pedido #{{ str_pad($venda->id_venda, 6, '0', STR_PAD_LEFT) }}</span>
                        <h5 class="fw-black mb-0 text-dark">Data: {{ \Carbon\Carbon::parse($venda->data_venda)->format('d/m/Y H:i') }}</h5>
                    </div>
                    <div class="text-end">
                        <span class="badge {{ $venda->status_venda == 'Aprovada' ? 'bg-success' : ($venda->status_venda == 'Cancelada' ? 'bg-danger' : 'bg-warning') }} rounded-pill fs-6 px-3">
                            {{ $venda->status_venda }}
                        </span>
                        <h4 class="fw-black text-success mt-2 mb-0">R$ {{ number_format($venda->valor_venda, 2, ',', '.') }}</h4>
                    </div>
                </div>
                
                <div class="row g-3">
                    @if($venda->pacotes->count() > 0)
                    <div class="col-md-6">
                        <h6 class="fw-bold text-muted text-uppercase small"><i class="fa-solid fa-gift me-1"></i> Pacotes</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($venda->pacotes as $vp)
                                <li class="list-group-item bg-transparent px-0 border-0 py-1">
                                    <i class="fa-solid fa-check text-success me-2"></i> {{ $vp->pivot->quantidade_pac }}x {{ $vp->nome_pacote }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    @if($venda->ingressos->count() > 0)
                    <div class="col-md-6">
                        <h6 class="fw-bold text-muted text-uppercase small"><i class="fa-solid fa-ticket me-1"></i> Ingressos</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($venda->ingressos as $vi)
                                <li class="list-group-item bg-transparent px-0 border-0 py-1">
                                    <i class="fa-solid fa-check text-success me-2"></i> {{ $vi->pivot->quantidade_ing }}x {{ $vi->nome_ingresso }}
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
                
            </div>
        </div>
        @endforeach
        
        @if($vendas->isEmpty())
        <div class="col-12 text-center py-5">
            <i class="fa-solid fa-box-open fa-3x text-muted mb-3 opacity-25"></i>
            <h5 class="fw-bold text-muted">Nenhuma compra encontrada com os filtros atuais.</h5>
        </div>
        @endif
    </div>
</div>
@endsection
