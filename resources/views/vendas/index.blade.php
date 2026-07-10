@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 class="fw-black text-magic m-0"><i class="fa-solid fa-ticket me-2"></i> @if(Auth::user()->hasGerencia()) Gestão de Vendas @else Minhas Compras @endif</h2>
    <a href="{{ route('vendas.create') }}" class="btn btn-park-primary shadow-sm"><i class="fa-solid fa-plus me-2"></i> Nova Compra</a>
</div>

@if($vendas->isEmpty())
    <div class="col-12">
        <div class="park-card text-center py-5">
            <i class="fa-solid fa-folder-open text-muted opacity-50 mb-3" style="font-size: 4rem;"></i>
            <h4 class="text-muted fw-bold">Nenhuma venda encontrada</h4>
            <p class="text-muted mb-0">Quando houver uma venda, ela aparecerá aqui.</p>
        </div>
    </div>
@else
        <div class="table-responsive">
            <table class="table table-park text-center">
                <thead>
                    <tr>
                        <th>ID da Venda</th>
                        <th>Data</th>
                        @if(Auth::user()->hasGerencia())
                            <th>Cliente</th>
                        @endif
                        <th>Valor Total</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vendas as $venda)
                        <tr>
                            <td class="fw-bold">#{{ str_pad($venda->id_venda, 5, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ \Carbon\Carbon::parse($venda->data_venda)->format('d/m/Y H:i') }}</td>
                            @if(Auth::user()->hasGerencia())
                                <td>{{ $venda->usuario->nome ?? 'Avulso' }}</td>
                            @endif
                            <td class="fw-bold text-primary">R$ {{ number_format($venda->valor_venda, 2, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('vendas.show', $venda) }}" class="btn btn-sm btn-park-outline px-3 rounded-pill">Ver Detalhes</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
