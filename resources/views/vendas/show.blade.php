@extends('layouts.app')
@section('content')
<div class="park-card mx-auto" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-magic"><i class="fa-solid fa-receipt me-2"></i> Detalhes da Compra #{{ str_pad($venda->id_venda, 5, '0', STR_PAD_LEFT) }}</h3>
        <a href="{{ route('vendas.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Voltar</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <h6 class="text-muted fw-bold">Data da Compra:</h6>
            <p class="fs-5">{{ \Carbon\Carbon::parse($venda->data_venda)->format('d/m/Y H:i') }}</p>
        </div>
        <div class="col-md-6">
            <h6 class="text-muted fw-bold">Valor Total:</h6>
            <p class="fs-5 text-primary fw-bold">R$ {{ number_format($venda->valor_venda, 2, ',', '.') }}</p>
        </div>
        @if(Auth::user()->hasGerencia())
        <div class="col-md-12">
            <h6 class="text-muted fw-bold">Cliente:</h6>
            <p class="fs-5">{{ $venda->usuario->nome ?? 'Avulso' }} ({{ $venda->usuario->email ?? 'N/A' }})</p>
        </div>
        @endif
    </div>

    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="fa-solid fa-ticket-simple me-2"></i> Ingressos Adquiridos</h5>
    <div class="table-responsive">
        <table class="table table-park">
            <thead>
                <tr>
                    <th>Atração</th>
                    <th>Qtd</th>
                    <th>Valor Unit.</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($venda->ingressos as $ingresso)
                    <tr>
                        <td class="fw-bold">{{ $ingresso->tipo_ingresso }}</td>
                        <td>{{ $ingresso->pivot->quantidade_ing }}</td>
                        <td>R$ {{ number_format($ingresso->valor_ingresso, 2, ',', '.') }}</td>
                        <td class="text-success fw-bold">R$ {{ number_format($ingresso->valor_ingresso * $ingresso->pivot->quantidade_ing, 2, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Nenhum ingresso avulso.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
