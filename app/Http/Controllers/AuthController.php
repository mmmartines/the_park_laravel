<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'senha' => ['required'],
        ]);

        $usuario = Usuario::where('email', $credentials['email'])->first();

        // Checagem segura caso haja hash, ou fallback para plaintext (legado)
        if ($usuario) {
            if (\Illuminate\Support\Facades\Hash::check($credentials['senha'], $usuario->senha) || $credentials['senha'] === $usuario->senha) {
                Auth::login($usuario);
                $request->session()->regenerate();
                return redirect()->intended('/');
            }
        }

        return back()->withErrors([
            'email' => 'As credenciais não coincidem com nossos registros.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:45|min:3',
            'data_nasc' => 'required|date',
            'rg' => 'required|string|max:20|unique:tbUsuario',
            'cpf' => 'required|string|max:20|unique:tbUsuario',
            'telefone' => 'nullable|string|max:20',
            'email' => 'required|email|max:45|unique:tbUsuario',
            'senha' => 'required|string|min:7|confirmed',
        ]);

        $usuario = Usuario::create([
            'nome' => $data['nome'],
            'data_nasc' => $data['data_nasc'],
            'rg' => $data['rg'],
            'cpf' => $data['cpf'],
            'telefone' => $data['telefone'] ?? null,
            'email' => $data['email'],
            'senha' => \Illuminate\Support\Facades\Hash::make($data['senha']),
            'tipo' => 'cliente',
            'ativa' => true,
        ]);

        Auth::login($usuario);
        return redirect('/');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
