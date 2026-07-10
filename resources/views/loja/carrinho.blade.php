@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center mb-4">
        <i class="fa-solid fa-cart-shopping fa-2x text-primary me-3"></i>
        <h2 class="fw-black text-dark mb-0">Meu Carrinho</h2>
    </div>

    @if(empty($carrinho['atracoes']) && empty($carrinho['pacotes']))
        <div class="park-card text-center py-5">
            <i class="fa-solid fa-basket-shopping fa-4x text-muted mb-3 opacity-50"></i>
            <h3 class="fw-bold text-muted">Seu carrinho está vazio</h3>
            <p class="text-muted mb-4">Que tal explorar a magia do The Park?</p>
            <a href="{{ route('loja.atracoes') }}" class="btn btn-primary rounded-pill px-4 me-2"><i class="fa-solid fa-wand-magic-sparkles me-2"></i> Ver Atrações</a>
            <a href="{{ route('loja.pacotes') }}" class="btn btn-outline-primary rounded-pill px-4"><i class="fa-solid fa-gift me-2"></i> Ver Pacotes</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                <form action="{{ route('carrinho.update') }}" method="POST" id="formUpdateCarrinho">
                    @csrf
                    
                    @if(!empty($carrinho['pacotes']))
                        <h4 class="fw-bold mb-3"><i class="fa-solid fa-gift text-magic me-2"></i> Pacotes Selecionados</h4>
                        @foreach($carrinho['pacotes'] as $id => $item)
                            <div class="park-card mb-3 d-flex align-items-center p-3">
                                <div class="bg-light p-3 rounded me-3 text-center" style="width: 80px;">
                                    <i class="fa-solid fa-box-open fs-2 text-primary"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="fw-bold mb-1">{{ $item['nome'] }}</h5>
                                    <div class="text-success fw-bold">R$ {{ number_format($item['preco'], 2, ',', '.') }} un.</div>
                                </div>
                                <div class="d-flex align-items-center gap-3">
                                    <div style="width: 100px;">
                                        <input type="number" name="pacotes[{{ $id }}][quantidade]" class="form-control text-center" value="{{ $item['quantidade'] }}" min="1">
                                    </div>
                                    <h5 class="fw-black text-dark mb-0" style="width: 120px; text-align: right;">R$ {{ number_format($item['preco'] * $item['quantidade'], 2, ',', '.') }}</h5>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="document.getElementById('formRemove-pacote-{{$id}}').submit();"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </div>
                        @endforeach
                    @endif

                    @if(!empty($carrinho['atracoes']))
                        <h4 class="fw-bold mb-3 mt-4"><i class="fa-solid fa-ticket text-magic me-2"></i> Ingressos para Atrações</h4>
                        <div class="alert alert-info border-0 rounded-3 mb-3">
                            <i class="fa-solid fa-circle-info me-2"></i> Para comprar ingressos avulsos, é obrigatório selecionar a data da visita.
                        </div>
                        @foreach($carrinho['atracoes'] as $id => $item)
                            <div class="park-card mb-3 d-flex flex-column p-3">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-light p-3 rounded me-3 text-center" style="width: 80px;">
                                        <i class="fa-solid fa-rocket fs-2 text-primary"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h5 class="fw-bold mb-1">{{ $item['nome'] }}</h5>
                                        <div class="text-success fw-bold">R$ {{ number_format($item['preco'], 2, ',', '.') }} un.</div>
                                    </div>
                                    <div class="d-flex align-items-center gap-3">
                                        <div style="width: 100px;">
                                            <input type="number" name="atracoes[{{ $id }}][quantidade]" class="form-control text-center" value="{{ $item['quantidade'] }}" min="1">
                                        </div>
                                        <h5 class="fw-black text-dark mb-0" style="width: 120px; text-align: right;">R$ {{ number_format($item['preco'] * $item['quantidade'], 2, ',', '.') }}</h5>
                                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="document.getElementById('formRemove-atracao-{{$id}}').submit();"><i class="fa-solid fa-trash"></i></button>
                                    </div>
                                </div>
                                <div class="bg-light p-3 rounded-3 d-flex gap-3 align-items-end border">
                                    <div class="flex-grow-1">
                                        <label class="form-label fw-bold small mb-1">Data da Visita</label>
                                        <input type="date" name="atracoes[{{ $id }}][data]" class="form-control" value="{{ $item['data'] }}" required>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-outline-secondary rounded-pill px-4"><i class="fa-solid fa-arrows-rotate me-2"></i> Atualizar Carrinho</button>
                    </div>
                </form>
            </div>
            
            <!-- Resumo e Checkout -->
            <div class="col-lg-4">
                <div class="park-card border-0 bg-primary text-white sticky-top" style="top: 100px;">
                    <h4 class="fw-black mb-4">Resumo do Pedido</h4>
                    
                    <div class="d-flex justify-content-between mb-3">
                        <span class="opacity-75">Subtotal</span>
                        <span class="fw-bold fs-5">R$ {{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                    
                    <hr class="border-white opacity-25">
                    
                    <div class="d-flex justify-content-between mb-4 align-items-center">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-black fs-2 text-warning">R$ {{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                    
                    <form action="{{ route('carrinho.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-light w-100 btn-lg rounded-pill fw-black text-primary" style="box-shadow: 0 5px 15px rgba(0,0,0,0.2);">
                            FECHAR COMPRA <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>
                    </form>
                    <p class="text-center small mt-3 opacity-75 mb-0"><i class="fa-solid fa-lock me-1"></i> Ambiente 100% Seguro</p>
                </div>
            </div>
        </div>
        
        <!-- Forms ocultos para remoção individual -->
        @foreach($carrinho['pacotes'] as $id => $item)
            <form id="formRemove-pacote-{{$id}}" action="{{ route('carrinho.remove') }}" method="POST" class="d-none">
                @csrf
                <input type="hidden" name="tipo" value="pacote">
                <input type="hidden" name="id" value="{{ $id }}">
            </form>
        @endforeach
        
        @foreach($carrinho['atracoes'] as $id => $item)
            <form id="formRemove-atracao-{{$id}}" action="{{ route('carrinho.remove') }}" method="POST" class="d-none">
                @csrf
                <input type="hidden" name="tipo" value="atracao">
                <input type="hidden" name="id" value="{{ $id }}">
            </form>
        @endforeach
    @endif
</div>
@endsection
