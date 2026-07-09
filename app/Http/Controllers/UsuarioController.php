<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    public function index()
    {
        if (!Auth::user()->isAdm()) abort(403);
        $usuarios = Usuario::all();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        if (!Auth::user()->isAdm()) abort(403);
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdm()) abort(403);

        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'data_nasc' => 'required|date',
            'rg' => 'required|string|max:20|unique:tbUsuario',
            'cpf' => 'required|string|max:20|unique:tbUsuario',
            'telefone' => 'nullable|string|max:20',
            'email' => 'required|email|unique:tbUsuario,email',
            'tipo' => 'required|in:cliente,gerente,adm',
            'senha' => 'required|min:6|confirmed'
        ]);

        $data['senha'] = Hash::make($data['senha']);
        $data['ativa'] = true;

        Usuario::create($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuário cadastrado com sucesso!');
    }

    public function show(Usuario $usuario)
    {
        if (!Auth::user()->isAdm() && Auth::id() !== $usuario->id_usuario) {
            abort(403);
        }
        return view('usuarios.show', compact('usuario'));
    }

    public function edit(Usuario $usuario)
    {
        if (!Auth::user()->isAdm() && Auth::id() !== $usuario->id_usuario) {
            abort(403);
        }
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, Usuario $usuario)
    {
        if (!Auth::user()->isAdm() && Auth::id() !== $usuario->id_usuario) {
            abort(403);
        }

        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'telefone' => 'nullable|string|max:20',
            'email' => 'required|email|unique:tbUsuario,email,' . $usuario->id_usuario . ',id_usuario',
            'tipo' => Auth::user()->isAdm() ? 'nullable|in:cliente,gerente,adm' : 'nullable',
        ]);

        if (Auth::user()->isAdm() && $request->has('tipo')) {
            $data['tipo'] = $request->tipo;
        }

        if ($request->filled('senha')) {
            $request->validate(['senha' => 'min:6|confirmed']);
            $data['senha'] = Hash::make($request->senha);
        }

        $usuario->update($data);

        return redirect()->route('welcome')->with('success', 'Perfil atualizado com sucesso!');
    }

    public function destroy(Usuario $usuario)
    {
        if (!Auth::user()->isAdm() && Auth::id() !== $usuario->id_usuario) {
            abort(403);
        }
        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Conta excluída com sucesso!');
    }
}
