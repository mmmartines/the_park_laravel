@extends('layouts.app')
@section('content')
<div class="park-card mx-auto" style="max-width: 600px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-magic"><i class="fa-solid fa-tags me-2"></i> Editar Ingresso</h3>
        <a href="{{ route('ingressos.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Voltar</a>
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

    <form action="{{ route('ingressos.update', $ingresso) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label text-muted fw-bold">Tipo de Ingresso (Ex: Inteira, Meia)</label>
            <input type="text" class="form-control" name="tipo_ingresso" value="{{ old('tipo_ingresso', $ingresso->tipo_ingresso) }}" required>
        </div>
        <div class="mb-4">
            <label class="form-label text-muted fw-bold">Valor (R$)</label>
            <input type="number" step="0.01" class="form-control" name="valor_ingresso" value="{{ old('valor_ingresso', $ingresso->valor_ingresso) }}" required>
        </div>
        
        <div class="mb-4 form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="requer_documento" name="requer_documento" value="1" {{ old('requer_documento', $ingresso->requer_documento) ? 'checked' : '' }}>
            <label class="form-check-label text-muted fw-bold" for="requer_documento">Requer apresentação de documento</label>
        </div>
        
        <div class="mb-4 form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="ativa_ingresso" name="ativa_ingresso" value="1" {{ old('ativa_ingresso', $ingresso->ativa_ingresso) ? 'checked' : '' }}>
            <label class="form-check-label text-muted fw-bold" for="ativa_ingresso">Ativo para vendas</label>
        </div>
        <div class="d-grid">
            <button type="submit" class="btn btn-park-primary btn-lg rounded-pill">Atualizar Ingresso</button>
        </div>
    </form>
</div>
@endsection
