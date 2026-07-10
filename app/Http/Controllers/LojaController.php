<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brinquedo;
use App\Models\Pacote;
use App\Models\Venda;
use Illuminate\Support\Facades\Auth;

class LojaController extends Controller
{
    public function atracoes()
    {
        $brinquedos = Brinquedo::where('ativa_brinquedo', true)->get();
        return view('loja.atracoes', compact('brinquedos'));
    }

    public function pacotes()
    {
        $pacotes = Pacote::where('ativa_pacote', true)->with('brinquedos')->get();
        return view('loja.pacotes', compact('pacotes'));
    }
    
    public function minhasCompras(Request $request)
    {
        $query = Venda::with(['ingressos', 'pacotes'])->where('tbUsuario_id_usuario', Auth::id());
        
        if ($request->filled('status')) {
            $query->where('status_venda', $request->status);
        }
        
        if ($request->filled('data_inicio')) {
            $query->whereDate('data_venda', '>=', $request->data_inicio);
        }
        
        if ($request->filled('data_fim')) {
            $query->whereDate('data_venda', '<=', $request->data_fim);
        }
        
        $ordem = $request->get('ordem', 'desc');
        $query->orderBy('data_venda', $ordem);
        
        $vendas = $query->get();
        
        return view('loja.minhas_compras', compact('vendas'));
    }
}
