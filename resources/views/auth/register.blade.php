@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="glass-card mt-4">
            <h3 class="fw-bold mb-4 text-center">Cadastro de Visitante</h3>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nome" class="form-label">Nome Completo</label>
                        <input type="text" class="form-control " id="nome" name="nome" value="{{ old('nome') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="data_nasc" class="form-label">Data de Nascimento</label>
                        <input type="date" class="form-control " id="data_nasc" name="data_nasc" value="{{ old('data_nasc') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="rg" class="form-label">RG</label>
                        <input type="text" class="form-control " id="rg" name="rg" value="{{ old('rg') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="cpf" class="form-label">CPF</label>
                        <input type="text" class="form-control " id="cpf" name="cpf" value="{{ old('cpf') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="text" class="form-control " id="telefone" name="telefone" value="{{ old('telefone') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <input type="email" class="form-control " id="email" name="email" value="{{ old('email') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" class="form-control " id="senha" name="senha" required>
                    </div>
                    <div class="col-md-6">
                        <label for="senha_confirmation" class="form-label">Confirme a Senha</label>
                        <input type="password" class="form-control " id="senha_confirmation" name="senha_confirmation" required>
                    </div>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-gradient btn-lg rounded-pill">Criar Conta</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


