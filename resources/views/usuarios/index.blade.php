@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-5">
    <h2 class="fw-black text-magic m-0"><i class="fa-solid fa-users-gear me-2"></i> Gestão de Usuários</h2>
    <a href="{{ route('usuarios.create') }}" class="btn btn-park-primary shadow-sm"><i class="fa-solid fa-plus me-2"></i> Novo Usuário</a>
</div>

@if($usuarios->isEmpty())
    <div class="col-12">
        <div class="park-card text-center py-5">
            <i class="fa-solid fa-folder-open text-muted opacity-50 mb-3" style="font-size: 4rem;"></i>
            <h4 class="text-muted fw-bold">Nenhum usuário cadastrado</h4>
            <p class="text-muted mb-0">Quando novos usuários forem criados, eles aparecerão aqui.</p>
        </div>
    </div>
@else
        <div class="table-responsive">
            <table class="table table-park text-center">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Perfil</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $user)
                        <tr>
                            <td class="fw-bold text-dark">{{ $user->nome }}</td>
                            <td class="text-muted">{{ $user->email }}</td>
                            <td>
                                @if($user->tipo === 'adm')
                                    <span class="badge bg-danger rounded-pill px-3">Administrador</span>
                                @elseif($user->tipo === 'gerente')
                                    <span class="badge bg-warning text-dark rounded-pill px-3">Gerente</span>
                                @else
                                    <span class="badge bg-primary rounded-pill px-3">Cliente</span>
                                @endif
                            </td>
                            <td>
                                @if($user->ativa)
                                    <span class="text-success fw-bold"><i class="fa-solid fa-check-circle me-1"></i> Ativo</span>
                                @else
                                    <span class="text-danger fw-bold"><i class="fa-solid fa-times-circle me-1"></i> Inativo</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('usuarios.edit', $user) }}" class="btn btn-sm btn-park-outline px-3 rounded-pill">Editar</a>
                                    
                                    @if(Auth::id() !== $user->id_usuario)
                                        <form action="{{ route('usuarios.destroy', $user) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger px-3 rounded-pill" onclick="confirmDelete(this, 'Tem certeza que deseja excluir o usuário {{ $user->nome }}?')">Excluir</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
