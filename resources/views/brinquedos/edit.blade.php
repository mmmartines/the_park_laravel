@extends('layouts.app')

@section('content')
<div class="park-card mx-auto" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-magic"><i class="fa-solid fa-pen-to-square me-2"></i> Editar Brinquedo</h3>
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

    <form action="{{ route('brinquedos.update', $brinquedo) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Nome do Brinquedo</label>
                <input type="text" class="form-control" name="nome_brinquedo" value="{{ old('nome_brinquedo', $brinquedo->nome_brinquedo) }}" required minlength="6" maxlength="45">
            </div>
            

            
            <div class="col-md-12 mt-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h5 class="m-0 text-info">Escala de Funcionamento (Semanal)</h5>
                    <button type="button" class="btn btn-sm btn-outline-info rounded-pill" onclick="addEscala()">+ Adicionar Horário</button>
                </div>
                <div id="escalas-container">
                    @foreach($escalas as $index => $escala)
                        <div class="row g-2 mb-2 align-items-end escala-row" id="escala-{{ $index }}">
                            <div class="col-md-4">
                                <label class="form-label small">Dia da Semana</label>
                                <select class="form-select" name="escalas[{{ $index }}][dia_semana]" required>
                                    <option value="0" {{ $escala->dia_semana == 0 ? 'selected' : '' }}>Domingo</option>
                                    <option value="1" {{ $escala->dia_semana == 1 ? 'selected' : '' }}>Segunda</option>
                                    <option value="2" {{ $escala->dia_semana == 2 ? 'selected' : '' }}>Terça</option>
                                    <option value="3" {{ $escala->dia_semana == 3 ? 'selected' : '' }}>Quarta</option>
                                    <option value="4" {{ $escala->dia_semana == 4 ? 'selected' : '' }}>Quinta</option>
                                    <option value="5" {{ $escala->dia_semana == 5 ? 'selected' : '' }}>Sexta</option>
                                    <option value="6" {{ $escala->dia_semana == 6 ? 'selected' : '' }}>Sábado</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Início</label>
                                <input type="time" class="form-control" name="escalas[{{ $index }}][horario_inicio]" value="{{ substr($escala->horario_inicio, 0, 5) }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small">Fim</label>
                                <input type="time" class="form-control" name="escalas[{{ $index }}][horario_fim]" value="{{ substr($escala->horario_fim, 0, 5) }}" required>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-danger w-100 rounded-pill" onclick="removeEscala({{ $index }})">X</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-md-12">
                <label class="form-label">Imagem do Brinquedo</label>
                @if($brinquedo->imagem_brinquedo)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $brinquedo->imagem_brinquedo) }}" alt="Imagem Atual" class="img-thumbnail" style="max-height: 100px;">
                    </div>
                @endif
                <input type="file" class="form-control" name="imagem_brinquedo" accept="image/*">
                <small class="text-muted">Deixe em branco para manter a imagem atual.</small>
            </div>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-park-primary btn-lg rounded-pill">Salvar Alterações</button>
        </div>
    </form>
</div>

<script>
    let escalaIndex = {{ count($escalas) }};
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
