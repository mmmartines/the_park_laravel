<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Usuario;

class PerfilController extends Controller
{
    public function edit()
    {
        $usuario = Auth::user();
        return view('perfil.edit', compact('usuario'));
    }

    public function update(Request $request)
    {
        $usuario = Auth::user();

        $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:tbUsuario,email,' . $usuario->id_usuario . ',id_usuario',
            'cpf' => 'required|string|max:14',
            'rg' => 'required|string|max:20',
            'telefone' => 'nullable|string|max:20',
            'data_nasc' => 'required|date',
            'senha_atual' => 'nullable|string|min:6',
            'nova_senha' => 'nullable|string|min:6|confirmed'
        ]);

        $dados = $request->only(['nome', 'email', 'cpf', 'rg', 'telefone', 'data_nasc']);

        // Atualizar senha se fornecida
        if ($request->filled('senha_atual') && $request->filled('nova_senha')) {
            if (Hash::check($request->senha_atual, $usuario->senha)) {
                $dados['senha'] = Hash::make($request->nova_senha);
            } else {
                return back()->withErrors(['senha_atual' => 'A senha atual está incorreta.']);
            }
        }

        Usuario::where('id_usuario', $usuario->id_usuario)->update($dados);

        return redirect()->route('perfil.edit')->with('success', 'Perfil atualizado com sucesso!');
    }
}
