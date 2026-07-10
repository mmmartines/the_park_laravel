@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <i class="fa-solid fa-user-pen fa-2x text-primary me-3"></i>
                <h2 class="fw-black text-dark mb-0">Meu Perfil</h2>
            </div>
            
            <div class="park-card">
                @if($errors->any())
                    <div class="alert alert-danger rounded-3 border-0 shadow-sm">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form action="{{ route('perfil.update') }}" method="POST">
                    @csrf
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-muted">Informações Pessoais</h5>
                    <div class="row g-4 mb-5">
                        <div class="col-md-12">
                            <label class="form-label fw-bold small text-uppercase">Nome Completo</label>
                            <input type="text" name="nome" class="form-control bg-light border-0" value="{{ old('nome', $usuario->nome) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">CPF</label>
                            <input type="text" name="cpf" class="form-control bg-light border-0" value="{{ old('cpf', $usuario->cpf) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">RG</label>
                            <input type="text" name="rg" class="form-control bg-light border-0" value="{{ old('rg', $usuario->rg) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">Data de Nascimento</label>
                            <input type="date" name="data_nasc" class="form-control bg-light border-0" value="{{ old('data_nasc', \Carbon\Carbon::parse($usuario->data_nasc)->format('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-uppercase">Telefone</label>
                            <input type="text" name="telefone" class="form-control bg-light border-0" value="{{ old('telefone', $usuario->telefone) }}">
                        </div>
                    </div>
                    
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-muted">Dados de Acesso</h5>
                    <div class="row g-4 mb-5">
                        <div class="col-md-12">
                            <label class="form-label fw-bold small text-uppercase">E-mail</label>
                            <input type="email" name="email" class="form-control bg-light border-0" value="{{ old('email', $usuario->email) }}" required>
                        </div>
                        
                        <div class="col-12 mt-4">
                            <div class="alert alert-light border rounded-3 mb-0">
                                <p class="fw-bold mb-3"><i class="fa-solid fa-lock me-2"></i> Alteração de Senha (opcional)</p>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small">Senha Atual</label>
                                        <input type="password" name="senha_atual" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Nova Senha</label>
                                        <input type="password" name="nova_senha" class="form-control form-control-sm">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small">Confirme a Nova Senha</label>
                                        <input type="password" name="nova_senha_confirmation" class="form-control form-control-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold shadow-sm">
                            <i class="fa-solid fa-floppy-disk me-2"></i> Salvar Alterações
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
