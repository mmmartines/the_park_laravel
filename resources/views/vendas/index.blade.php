@extends('layouts.app')
@section('content')
<div class="park-card mx-auto" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-magic"><i class="fa-solid fa-ticket me-2"></i> @if(Auth::user()->hasGerencia()) Gestão de Vendas @else Minhas Compras @endif</h3>
        <a href="{{ route('vendas.create') }}" class="btn btn-park-primary shadow-sm"><i class="fa-solid fa-plus me-2"></i> Nova Compra</a>
    </div>

    @if($vendas->isEmpty())
        <div class="text-center p-5">
            <i class="fa-solid fa-ghost fa-4x text-muted opacity-50 mb-3"></i>
            <h5 class="fw-bold text-muted">Nenhuma venda encontrada.</h5>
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
</div>
@endsection
