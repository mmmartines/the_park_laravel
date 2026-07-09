@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="park-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold m-0 text-magic">Cadastrar Novo Brinquedo</h3>
                <a href="{{ route('brinquedos.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Voltar</a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('brinquedos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label">Nome do Brinquedo</label>
                        <input type="text" class="form-control" name="nome_brinquedo" value="{{ old('nome_brinquedo') }}" required minlength="6" maxlength="45">
                    </div>
                    
                    <div class="col-md-6">
                        <label class="form-label">Tempo da Sessão (minutos)</label>
                        <input type="number" class="form-control" name="sessao_brinquedo" value="{{ old('sessao_brinquedo') }}" required min="1">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Capacidade Máxima por Sessão</label>
                        <input type="number" class="form-control" name="capacidade_brinquedo" value="{{ old('capacidade_brinquedo') }}" required min="1">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Ingresso Necessário</label>
                        <select class="form-select" name="tbIngresso_id_ingresso" required>
                            <option value="">Selecione...</option>
                            @foreach($ingressos as $ingresso)
                                <option value="{{ $ingresso->id_ingresso }}" {{ old('tbIngresso_id_ingresso') == $ingresso->id_ingresso ? 'selected' : '' }}>
                                    {{ $ingresso->tipo_ingresso }} - R$ {{ number_format($ingresso->valor_ingresso, 2, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-12 mt-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="m-0 text-info">Escala de Funcionamento (Semanal)</h5>
                            <button type="button" class="btn btn-sm btn-outline-info rounded-pill" onclick="addEscala()">+ Adicionar Horário</button>
                        </div>
                        <div id="escalas-container">
                            <!-- JS vai injetar os campos aqui -->
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Imagem do Brinquedo</label>
                        <input type="file" class="form-control" name="imagem_brinquedo" accept="image/*">
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-park-primary btn-lg rounded-pill">Cadastrar Brinquedo e Escala</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    let escalaIndex = 0;
    const diasSemana = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];

    function addEscala() {
        const container = document.getElementById('escalas-container');
        let options = '';
        diasSemana.forEach((dia, idx) => {
            options += `<option value="${idx}">${dia}</option>`;
        });

        const html = `
            <div class="row g-2 mb-2 align-items-end escala-row" id="escala-${escalaIndex}">
                <div class="col-md-4">
                    <label class="form-label small">Dia da Semana</label>
                    <select class="form-select" name="escalas[${escalaIndex}][dia_semana]" required>
                        ${options}
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Início</label>
                    <input type="time" class="form-control" name="escalas[${escalaIndex}][horario_inicio]" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Fim</label>
                    <input type="time" class="form-control" name="escalas[${escalaIndex}][horario_fim]" required>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger w-100 rounded-pill" onclick="removeEscala(${escalaIndex})">X</button>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        escalaIndex++;
    }

    function removeEscala(index) {
        document.getElementById(`escala-${index}`).remove();
    }
</script>
@endsection
