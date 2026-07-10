@extends('layouts.app')

@section('content')
<div class="park-card mx-auto" style="max-width: 800px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0 text-magic"><i class="fa-solid fa-user-plus me-2"></i> Cadastrar Novo Usuário</h3>
        <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Voltar</a>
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

    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-muted fw-bold">Nome Completo</label>
                <input type="text" class="form-control" name="nome" value="{{ old('nome') }}" required>
            </div>
            
            <div class="col-md-6">
                <label class="form-label text-muted fw-bold">E-mail</label>
                <input type="email" class="form-control" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label text-muted fw-bold">Data de Nascimento</label>
                <input type="date" class="form-control" name="data_nasc" value="{{ old('data_nasc') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label text-muted fw-bold">RG</label>
                <input type="text" class="form-control" name="rg" value="{{ old('rg') }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label text-muted fw-bold">CPF</label>
                <input type="text" class="form-control" name="cpf" value="{{ old('cpf') }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label text-muted fw-bold">Telefone</label>
                <input type="text" class="form-control" name="telefone" value="{{ old('telefone') }}">
            </div>

            <div class="col-md-6">
                <label class="form-label text-magic fw-bold">Perfil / Tipo de Usuário</label>
                <select name="tipo" class="form-select border-magic" required>
                    <option value="cliente" {{ old('tipo') == 'cliente' ? 'selected' : '' }}>Cliente</option>
                    <option value="gerente" {{ old('tipo') == 'gerente' ? 'selected' : '' }}>Gerente</option>
                    <option value="adm" {{ old('tipo') == 'adm' ? 'selected' : '' }}>Administrador</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label text-muted fw-bold">Senha (mín. 6 caracteres)</label>
                <input type="password" class="form-control" name="senha" required>
            </div>

            <div class="col-md-6">
                <label class="form-label text-muted fw-bold">Confirmar Senha</label>
                <input type="password" class="form-control" name="senha_confirmation" required>
            </div>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-park-primary btn-lg rounded-pill">Registrar Usuário</button>
        </div>
    </form>
</div>
@endsection
