@extends('layouts.app')

@section('content')
<div class="park-card mx-auto" style="max-width: 900px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-magic"><i class="fa-solid fa-ticket me-2"></i> @if(Auth::user()->hasGerencia()) Nova Venda / Bilheteria @else Nova Compra @endif</h3>
        <a href="{{ route('vendas.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Voltar</a>
    </div>
    
    @if($errors->any())
        <div class="alert alert-danger rounded-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tabs para alternar entre Ingressos e Pacotes -->
    <ul class="nav nav-pills mb-4" id="vendaTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill fw-bold" id="ingressos-tab" data-bs-toggle="tab" data-bs-target="#ingressos" type="button" role="tab">Agendar Atrações</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold" id="pacotes-tab" data-bs-toggle="tab" data-bs-target="#pacotes" type="button" role="tab">Comprar Pacotes Promocionais</button>
        </li>
    </ul>

    <div class="tab-content" id="vendaTabsContent">
        <!-- TAB INGRESSOS / AGENDAMENTO -->
        <div class="tab-pane fade show active" id="ingressos" role="tabpanel">
            <form action="{{ route('vendas.store') }}" method="POST" id="vendaAgendamentoForm">
                @csrf
                <input type="hidden" name="tipo_compra" value="ingressos">
                
                @if(Auth::user()->hasGerencia())
                    <div class="mb-4 p-3 rounded-4" style="background: rgba(138, 43, 226, 0.05); border: 2px dashed var(--park-magic);">
                        <label class="form-label text-magic fw-bold"><i class="fa-solid fa-user-tag me-2"></i> Selecionar Cliente (Venda em Bilheteria)</label>
                        <select name="id_cliente_venda" id="cliente_agendamento" class="form-select border-magic" onchange="carregarSaldos()">
                            <option value="">Para mim mesmo (Usuário Logado)</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id_usuario }}" {{ old('id_cliente_venda') == $cliente->id_usuario ? 'selected' : '' }}>
                                    {{ $cliente->nome }} ({{ $cliente->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="row mb-4 g-3">
                    <div class="col-md-4">
                        <label class="form-label text-muted fw-bold">Data da Visita</label>
                        <input type="date" name="data_venda_agendamento" id="data_venda" class="form-control" value="{{ date('Y-m-d') }}" required onchange="limparAgendamentos()">
                    </div>
                    <div class="col-md-5">
                        <label class="form-label text-muted fw-bold">Selecionar Atração Mágica</label>
                        <select id="brinquedo_select" class="form-select">
                            <option value="">Escolha seu brinquedo...</option>
                            @foreach($brinquedos as $brinquedo)
                                <option value="{{ $brinquedo->id_brinquedo }}">{{ $brinquedo->nome_brinquedo }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted fw-bold">Pagamento por vaga</label>
                        <select id="pagamento_select" class="form-select">
                            <optgroup label="Ingressos Avulsos">
                                @foreach($ingressos as $ingresso)
                                    <option value="ingresso_{{ $ingresso->id_ingresso }}">{{ $ingresso->tipo_ingresso }} - R$ {{ number_format($ingresso->valor_ingresso, 2, ',', '.') }}</option>
                                @endforeach
                            </optgroup>
                            <optgroup label="Meus Pacotes" id="saldos_optgroup">
                                <!-- Preenchido via JS -->
                            </optgroup>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <button type="button" class="btn btn-outline-primary" onclick="adicionarAoCarrinho()">
                        <i class="fa-solid fa-plus me-1"></i> Adicionar Atração ao Carrinho
                    </button>
                </div>

                <h5 class="mt-4 pb-2 fw-bold text-magic"><i class="fa-solid fa-cart-shopping me-2"></i> Carrinho de Atrações</h5>
                <div class="table-responsive">
                    <table class="table table-park text-center align-middle" id="carrinho_table">
                        <thead>
                            <tr>
                                <th>Brinquedo</th>
                                <th>Pagamento</th>
                                <th>Qtd. Vagas</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- JS injeta itens do carrinho aqui -->
                        </tbody>
                    </table>
                </div>

                <button type="submit" class="btn btn-park-primary w-100 mt-3" id="btnComprarAgendamento" disabled>Confirmar e Pagar / Agendar</button>
            </form>
        </div>

        <!-- TAB PACOTES -->
        <div class="tab-pane fade" id="pacotes" role="tabpanel">
            <form action="{{ route('vendas.store') }}" method="POST">
                @csrf
                <input type="hidden" name="tipo_compra" value="pacotes">
                
                @if(Auth::user()->hasGerencia())
                    <div class="mb-4 p-3 rounded-4" style="background: rgba(138, 43, 226, 0.05); border: 2px dashed var(--park-magic);">
                        <label class="form-label text-magic fw-bold"><i class="fa-solid fa-user-tag me-2"></i> Selecionar Cliente (Venda em Bilheteria)</label>
                        <select name="id_cliente_venda" class="form-select border-magic">
                            <option value="">Para mim mesmo (Usuário Logado)</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id_usuario }}">{{ $cliente->nome }} ({{ $cliente->email }})</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="row mb-4 g-3">
                    <div class="col-md-8">
                        <label class="form-label text-muted fw-bold">Selecione o Pacote Promocional</label>
                        <select name="id_pacote" class="form-select" required>
                            <option value="">Escolha um pacote...</option>
                            @foreach($pacotes as $pacote)
                                <option value="{{ $pacote->id_pacote }}">
                                    {{ $pacote->nome_pacote }} 
                                    ({{ $pacote->quantidade_ingresso }} acessos) 
                                    - R$ {{ number_format($pacote->valor_pacote, 2, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted fw-bold">Quantidade de Pacotes</label>
                        <input type="number" name="qtd_pacote" class="form-control" value="1" min="1" required>
                    </div>
                </div>
                
                <div class="alert alert-info rounded-4 border-0 shadow-sm">
                    <i class="fa-solid fa-circle-info me-2"></i> Ao comprar um pacote, você receberá um <strong>Saldo de Acessos</strong> na sua conta, que poderá ser usado posteriormente para agendar os brinquedos (na aba Agendar Atrações).
                </div>

                <button type="submit" class="btn btn-park-primary w-100 mt-3">Comprar Pacote(s)</button>
            </form>
        </div>
    </div>
</div>

<script>
    let agendamentoIndex = 0;
    let brinquedosNome = {
        @foreach($brinquedos as $b)
        "{{ $b->id_brinquedo }}": "{{ $b->nome_brinquedo }}",
        @endforeach
    };

    document.addEventListener('DOMContentLoaded', function() {
        carregarSaldos();
    });

    function limparAgendamentos() {
        document.querySelector('#carrinho_table tbody').innerHTML = '';
        verificarCarrinho();
    }

    function carregarSaldos() {
        const clienteSelect = document.getElementById('cliente_agendamento');
        let userId = '';
        if (clienteSelect) {
            userId = clienteSelect.value;
        }
        
        fetch(`/vendas/saldos-disponiveis?id_usuario=${userId}`)
            .then(res => res.json())
            .then(data => {
                const optgroup = document.getElementById('saldos_optgroup');
                optgroup.innerHTML = '';
                
                if (data.length === 0) {
                    optgroup.innerHTML = '<option value="" disabled>Nenhum pacote com saldo</option>';
                    return;
                }
                
                data.forEach(saldo => {
                    const nome = saldo.pacote.nome_pacote;
                    const restam = saldo.quantidade_restante;
                    optgroup.innerHTML += `<option value="saldo_${saldo.id_saldo}">${nome} (Restam ${restam} acessos)</option>`;
                });
            });
    }


    function adicionarAoCarrinho() {
        const id_brinquedo = document.getElementById('brinquedo_select').value;
        if(!id_brinquedo) {
            alert('Por favor, selecione uma atração.');
            return;
        }

        const tbody = document.querySelector('#carrinho_table tbody');
        
        const formPagSelect = document.getElementById('pagamento_select');
        const formaPagamValue = formPagSelect.value;
        const formaPagamText = formPagSelect.options[formPagSelect.selectedIndex].text;
        
        if(!formaPagamValue) {
            alert('Por favor, selecione uma forma de pagamento (Ingresso ou Pacote) válida.');
            return;
        }

        const nome = brinquedosNome[id_brinquedo];
        
        const html = `
            <tr id="carrinho_row_${agendamentoIndex}">
                <td class="fw-bold text-dark">
                    ${nome}
                    <input type="hidden" name="agendamentos[${agendamentoIndex}][id_brinquedo]" value="${id_brinquedo}">
                </td>
                <td>
                    <span class="badge bg-light text-dark border border-secondary">${formaPagamText}</span>
                    <input type="hidden" name="agendamentos[${agendamentoIndex}][forma_pagamento]" value="${formaPagamValue}">
                </td>
                <td>
                    <input type="number" name="agendamentos[${agendamentoIndex}][quantidade]" class="form-control text-center mx-auto" value="1" min="1" max="100" style="width: 80px">
                </td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger rounded-pill px-3" onclick="removerDoCarrinho(${agendamentoIndex})">Remover</button>
                </td>
            </tr>
        `;
        
        tbody.insertAdjacentHTML('beforeend', html);
        agendamentoIndex++;
        verificarCarrinho();
    }

    function removerDoCarrinho(idx) {
        document.getElementById(`carrinho_row_${idx}`).remove();
        verificarCarrinho();
    }

    function verificarCarrinho() {
        const trs = document.querySelectorAll('#carrinho_table tbody tr');
        document.getElementById('btnComprarAgendamento').disabled = trs.length === 0;
    }
</script>
@endsection
