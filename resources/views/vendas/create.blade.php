@extends('layouts.app')

@section('content')
<div class="park-card mx-auto" style="max-width: 800px;">
    <h3 class="mb-4 fw-bold text-magic text-center"><i class="fa-solid fa-ticket me-2"></i> Nova Compra de Ingressos</h3>
    
    @if($errors->any())
        <div class="alert alert-danger rounded-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('vendas.store') }}" method="POST" id="vendaForm">
        @csrf
        
        @if(Auth::user()->hasGerencia())
            <div class="mb-4 p-3 rounded-4" style="background: rgba(138, 43, 226, 0.05); border: 2px dashed var(--park-magic);">
                <label class="form-label text-magic fw-bold"><i class="fa-solid fa-user-tag me-2"></i> Selecionar Cliente (Venda em Bilheteria)</label>
                <select name="id_cliente_venda" class="form-select border-magic">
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
            <div class="col-md-5">
                <label class="form-label text-muted fw-bold">Data da Visita</label>
                <input type="date" name="data_venda" id="data_venda" class="form-control" value="{{ date('Y-m-d') }}" required onchange="limparAgendamentos()">
            </div>
            <div class="col-md-7">
                <label class="form-label text-muted fw-bold">Selecionar Atração Mágica</label>
                <select id="brinquedo_select" class="form-select" onchange="carregarHorarios()">
                    <option value="">Escolha seu brinquedo...</option>
                    @foreach($brinquedos as $brinquedo)
                        <option value="{{ $brinquedo->id_brinquedo }}">{{ $brinquedo->nome_brinquedo }} (R$ {{ number_format($brinquedo->ingresso->valor_ingresso ?? 0, 2, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div id="horarios_container" class="mb-5 d-none p-4 rounded-4" style="background: rgba(72,198,239,0.1);">
            <h5 class="text-sky fw-bold mb-3"><i class="fa-regular fa-clock me-2"></i> Horários Disponíveis</h5>
            <div id="horarios_list" class="d-flex flex-wrap gap-2">
                <!-- JS injeta os botões de horário aqui -->
            </div>
        </div>

        <h5 class="mt-4 pb-2 fw-bold text-magic"><i class="fa-solid fa-cart-shopping me-2"></i> Meu Carrinho Mágico</h5>
        <div class="table-responsive">
            <table class="table table-park text-center" id="carrinho_table">
                <thead>
                    <tr>
                        <th>Brinquedo</th>
                        <th>Horário</th>
                        <th>Qtd.</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- JS injeta itens do carrinho aqui -->
                </tbody>
            </table>
        </div>

        <button type="submit" class="btn btn-park-primary w-100 mt-3" id="btnComprar" disabled>Confirmar e Pagar</button>
    </form>
</div>

<script>
    let agendamentoIndex = 0;
    let brinquedosNome = {
        @foreach($brinquedos as $b)
        "{{ $b->id_brinquedo }}": "{{ $b->nome_brinquedo }}",
        @endforeach
    };

    function limparAgendamentos() {
        document.querySelector('#carrinho_table tbody').innerHTML = '';
        verificarCarrinho();
        carregarHorarios();
    }

    function carregarHorarios() {
        const id_brinquedo = document.getElementById('brinquedo_select').value;
        const data_venda = document.getElementById('data_venda').value;
        const container = document.getElementById('horarios_container');
        const list = document.getElementById('horarios_list');

        list.innerHTML = '';

        if(!id_brinquedo || !data_venda) {
            container.classList.add('d-none');
            return;
        }

        container.classList.remove('d-none');
        list.innerHTML = '<span class="text-muted fw-bold"><i class="fa-solid fa-spinner fa-spin"></i> Procurando horários mágicos...</span>';

        fetch(`/vendas/horarios-disponiveis?id_brinquedo=${id_brinquedo}&data=${data_venda}`)
            .then(res => res.json())
            .then(data => {
                list.innerHTML = '';
                if(data.length === 0) {
                    list.innerHTML = '<span class="text-danger fw-bold"><i class="fa-solid fa-face-frown"></i> Poxa, nenhum horário disponível para este dia.</span>';
                    return;
                }
                
                data.forEach(h => {
                    list.innerHTML += `
                        <button type="button" class="btn-time-slot" onclick="adicionarAoCarrinho(${id_brinquedo}, '${h.horario}', ${h.disponiveis})">
                            ${h.horario} <br><small class="text-muted">${h.disponiveis} vagas</small>
                        </button>
                    `;
                });
            }).catch(err => {
                list.innerHTML = '<span class="text-danger fw-bold">Erro ao carregar horários.</span>';
            });
    }

    function adicionarAoCarrinho(id_brinquedo, horario, maxVagas) {
        const tbody = document.querySelector('#carrinho_table tbody');
        
        const existente = document.querySelector(`input[name="agendamentos[${agendamentoIndex}][horario]"][value="${horario}"]`);
        if(existente) {
            alert('Você já adicionou este horário ao carrinho.');
            return;
        }

        const nome = brinquedosNome[id_brinquedo];
        
        const html = `
            <tr id="carrinho_row_${agendamentoIndex}">
                <td class="fw-bold text-dark">
                    ${nome}
                    <input type="hidden" name="agendamentos[${agendamentoIndex}][id_brinquedo]" value="${id_brinquedo}">
                </td>
                <td class="text-primary fw-bold">
                    ${horario}
                    <input type="hidden" name="agendamentos[${agendamentoIndex}][horario]" value="${horario}">
                </td>
                <td>
                    <input type="number" name="agendamentos[${agendamentoIndex}][quantidade]" class="form-control text-center mx-auto" value="1" min="1" max="${maxVagas}" style="width: 80px">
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
        document.getElementById('btnComprar').disabled = trs.length === 0;
    }
</script>
@endsection
