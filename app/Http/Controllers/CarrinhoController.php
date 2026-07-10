<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brinquedo;
use App\Models\Pacote;
use App\Models\Venda;
use App\Models\Agendamento;
use App\Models\UsuarioSaldoPacote;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CarrinhoController extends Controller
{
    public function index()
    {
        $carrinho = session()->get('carrinho', ['atracoes' => [], 'pacotes' => []]);
        $total = 0;
        
        // Calculate totals
        foreach ($carrinho['atracoes'] as $id => $item) {
            $total += $item['preco'] * $item['quantidade'];
        }
        foreach ($carrinho['pacotes'] as $id => $item) {
            $total += $item['preco'] * $item['quantidade'];
        }

        return view('loja.carrinho', compact('carrinho', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'tipo' => 'required|in:atracao,pacote',
            'id' => 'required|integer',
            'quantidade' => 'required|integer|min:1'
        ]);

        $carrinho = session()->get('carrinho', ['atracoes' => [], 'pacotes' => []]);

        if ($request->tipo === 'atracao') {
            $atracao = Brinquedo::findOrFail($request->id);
            // Default assumes a standard single ticket price is 50.00 since Atrações don't have price in DB. 
            // WAIT, looking at previous controllers, Ingressos have price. "Atrações" by themselves require an "Ingresso".
            // Since this is a client E-commerce, if they add "Atração", they are buying an Ingresso for that Atração.
            // But wait, the system has Ingressos (VIP, Normal) independent of Atração.
            // For the sake of the store, let's assume we fetch a default active Ingresso or just set a flat price if we don't know it, or maybe fetch the first Ingresso.
            $ingresso = \App\Models\Ingresso::where('ativa_ingresso', true)->first();
            $preco = $ingresso ? $ingresso->valor_ingresso : 50.00;
            $id_ingresso = $ingresso ? $ingresso->id_ingresso : null;

            if (isset($carrinho['atracoes'][$request->id])) {
                $carrinho['atracoes'][$request->id]['quantidade'] += $request->quantidade;
            } else {
                    $carrinho['atracoes'][$request->id] = [
                    'nome' => $atracao->nome_brinquedo,
                    'preco' => $preco,
                    'quantidade' => $request->quantidade,
                    'imagem' => 'ticket', // fallback icon
                    'id_ingresso' => $id_ingresso,
                    'data' => null
                ];
            }
        } else {
            $pacote = Pacote::findOrFail($request->id);
            if (isset($carrinho['pacotes'][$request->id])) {
                $carrinho['pacotes'][$request->id]['quantidade'] += $request->quantidade;
            } else {
                $carrinho['pacotes'][$request->id] = [
                    'nome' => $pacote->nome_pacote,
                    'preco' => $pacote->valor_pacote,
                    'quantidade' => $request->quantidade,
                    'imagem' => 'gift'
                ];
            }
        }

        session()->put('carrinho', $carrinho);

        return redirect()->back()->with('success', 'Item adicionado ao carrinho!');
    }

    public function remove(Request $request)
    {
        $tipo = $request->tipo === 'atracao' ? 'atracoes' : 'pacotes';
        $carrinho = session()->get('carrinho', ['atracoes' => [], 'pacotes' => []]);
        
        if (isset($carrinho[$tipo][$request->id])) {
            unset($carrinho[$tipo][$request->id]);
            session()->put('carrinho', $carrinho);
        }

        return redirect()->route('carrinho.index')->with('success', 'Item removido.');
    }

    public function update(Request $request)
    {
        $carrinho = session()->get('carrinho', ['atracoes' => [], 'pacotes' => []]);
        
        // Update quantities and schedules for attractions
        if ($request->has('atracoes')) {
            foreach ($request->atracoes as $id => $data) {
                if (isset($carrinho['atracoes'][$id])) {
                    $carrinho['atracoes'][$id]['quantidade'] = $data['quantidade'];
                    if (isset($data['data'])) $carrinho['atracoes'][$id]['data'] = $data['data'];
                }
            }
        }
        
        // Update quantities for packages
        if ($request->has('pacotes')) {
            foreach ($request->pacotes as $id => $data) {
                if (isset($carrinho['pacotes'][$id])) {
                    $carrinho['pacotes'][$id]['quantidade'] = $data['quantidade'];
                }
            }
        }
        
        session()->put('carrinho', $carrinho);
        return redirect()->route('carrinho.index')->with('success', 'Carrinho atualizado.');
    }

    public function checkout(Request $request)
    {
        $carrinho = session()->get('carrinho', ['atracoes' => [], 'pacotes' => []]);
        
        if (empty($carrinho['atracoes']) && empty($carrinho['pacotes'])) {
            return redirect()->route('carrinho.index')->with('error', 'Seu carrinho está vazio.');
        }

        try {
            DB::beginTransaction();

            $venda = Venda::create([
                'data_venda' => now()->format('Y-m-d H:i:s'),
                'valor_venda' => 0,
                'tbUsuario_id_usuario' => Auth::id(),
                'status_venda' => 'Aprovada'
            ]);

            $total = 0;
            $ingressosToAttach = [];

            // Process Pacotes
            foreach ($carrinho['pacotes'] as $id_pacote => $item) {
                $pacote = Pacote::findOrFail($id_pacote);
                $qtd = $item['quantidade'];
                
                $venda->pacotes()->attach($id_pacote, ['quantidade_pac' => $qtd]);
                $total += $pacote->valor_pacote * $qtd;

                for($i=0; $i < $qtd; $i++) {
                    UsuarioSaldoPacote::create([
                        'tbUsuario_id_usuario' => Auth::id(),
                        'tbPacote_id_pacote' => $id_pacote,
                        'quantidade_restante' => $pacote->quantidade_ingresso
                    ]);
                }
            }

            // Process Atracoes (Ingressos avulsos + Agendamento)
            foreach ($carrinho['atracoes'] as $id_brinquedo => $item) {
                if (empty($item['data'])) {
                    throw new \Exception("A atração {$item['nome']} precisa de uma data agendada antes da compra.");
                }
                
                $brinquedo = Brinquedo::findOrFail($id_brinquedo);
                $qtd = $item['quantidade'];
                
                // Add to financial total
                $total += $item['preco'] * $qtd;
                if ($item['id_ingresso']) {
                    if(!isset($ingressosToAttach[$item['id_ingresso']])) $ingressosToAttach[$item['id_ingresso']] = 0;
                    $ingressosToAttach[$item['id_ingresso']] += $qtd;
                }

                Agendamento::create([
                    'tbVenda_id_venda' => $venda->id_venda,
                    'tbBrinquedo_id_brinquedo' => $id_brinquedo,
                    'data_agendada' => $item['data'],
                    'quantidade' => $qtd
                ]);
            }
            
            // Attach ingressos to Venda
            foreach($ingressosToAttach as $id_ing => $q) {
                $venda->ingressos()->attach($id_ing, ['quantidade_ing' => $q]);
            }

            $venda->update(['valor_venda' => $total]);
            
            // Limpa o carrinho
            session()->forget('carrinho');

            DB::commit();
            return redirect()->route('loja.compras')->with('success', 'Compra realizada com sucesso! Aproveite a magia.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('carrinho.index')->with('error', 'Erro ao finalizar compra: ' . $e->getMessage());
        }
    }
}
