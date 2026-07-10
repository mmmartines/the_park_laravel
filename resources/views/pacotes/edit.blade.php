@extends('layouts.app')

@section('content')
<div class="park-card mx-auto" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-magic"><i class="fa-solid fa-pen-to-square me-2"></i> Editar Pacote</h3>
        <a href="{{ route('pacotes.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Voltar</a>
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

    <form action="{{ route('pacotes.update', $pacote) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">Nome do Pacote</label>
                <input type="text" class="form-control" name="nome_pacote" value="{{ old('nome_pacote', $pacote->nome_pacote) }}" required minlength="6" maxlength="45">
            </div>
            
            <div class="col-md-6">
                <label class="form-label">Quantidade de Acessos</label>
                <input type="number" class="form-control" name="quantidade_ingresso" value="{{ old('quantidade_ingresso', $pacote->quantidade_ingresso) }}" required min="1">
            </div>

            <div class="col-md-6">
                <label class="form-label">Valor (R$)</label>
                <input type="number" step="0.01" class="form-control" name="valor_pacote" value="{{ old('valor_pacote', $pacote->valor_pacote) }}" required min="0">
            </div>

            <div class="col-md-12 mt-4">
                <label class="form-label fw-bold">Dias da Semana Permitidos</label>
                <p class="small text-muted mb-2">Se nenhum for marcado, o pacote valerá para todos os dias.</p>
                <div class="d-flex flex-wrap gap-3">
                    @php
                        $dias = [
                            0 => 'Domingo', 1 => 'Segunda', 2 => 'Terça', 
                            3 => 'Quarta', 4 => 'Quinta', 5 => 'Sexta', 6 => 'Sábado'
                        ];
                        $diasSelecionados = is_array($pacote->dias_semana) ? $pacote->dias_semana : [];
                    @endphp
                    @foreach($dias as $num => $nome)
                        <div class="form-check form-check-inline m-0">
                            <input class="form-check-input" type="checkbox" name="dias_semana[]" value="{{ $num }}" id="dia_{{ $num }}" {{ in_array($num, $diasSelecionados) ? 'checked' : '' }}>
                            <label class="form-check-label" for="dia_{{ $num }}">{{ $nome }}</label>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-md-12 mt-4">
                <label class="form-label fw-bold">Atrações Permitidas</label>
                <p class="small text-muted mb-2">Se nenhuma for marcada, o pacote valerá para todas as atrações.</p>
                <div class="row g-2">
                    @php
                        $brinquedosSelecionados = $pacote->brinquedos->pluck('id_brinquedo')->toArray();
                    @endphp
                    @foreach($brinquedos as $brinquedo)
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="brinquedos[]" value="{{ $brinquedo->id_brinquedo }}" id="brinq_{{ $brinquedo->id_brinquedo }}" {{ in_array($brinquedo->id_brinquedo, $brinquedosSelecionados) ? 'checked' : '' }}>
                                <label class="form-check-label" for="brinq_{{ $brinquedo->id_brinquedo }}">
                                    {{ $brinquedo->nome_brinquedo }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-md-12 mt-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="ativa_pacote" id="ativa_pacote" value="1" {{ $pacote->ativa_pacote ? 'checked' : '' }}>
                    <label class="form-check-label" for="ativa_pacote">Pacote Ativo</label>
                </div>
            </div>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-park-primary btn-lg rounded-pill">Salvar Alterações</button>
        </div>
    </form>
</div>
@endsection
