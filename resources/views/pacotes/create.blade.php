@extends('layouts.app')
@section('content')
<div class="glass-card">
    <h3>Criar Pacote</h3>
    <form action="{{ route('pacotes.store') }}" method="POST">
        @csrf
        <div class="mb-3"><label>Nome</label><input type="text" name="nome_pacote" class="form-control" required minlength="6"></div>
        <div class="mb-3"><label>Quantidade de Ingressos</label><input type="number" name="quantidade_ingresso" class="form-control" required></div>
        <div class="mb-3"><label>Valor (R$)</label><input type="number" step="0.01" name="valor_pacote" class="form-control" required></div>
        <div class="mb-3"><label>Ingresso</label>
            <select name="tbIngresso_id_ingresso" class="form-control" required>
                @foreach($ingressos as $ing)
                    <option value="{{ $ing->id_ingresso }}">{{ $ing->tipo_ingresso }}</option>
                @endforeach
            </select>
        </div>
        <button class="btn btn-primary">Salvar</button>
    </form>
</div>
@endsection

