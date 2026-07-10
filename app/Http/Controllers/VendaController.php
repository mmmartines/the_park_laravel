<?php
namespace App\Http\Controllers;

use App\Models\Venda;
use App\Models\Usuario;
use App\Models\Brinquedo;
use App\Models\EscalaBrinquedo;
use App\Models\Agendamento;
use App\Models\Ingresso;
use App\Models\Pacote;
use App\Models\UsuarioSaldoPacote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VendaController extends Controller
{
    public function index()
    {
        if (Auth::user()->hasGerencia()) {
            $vendas = Venda::with(['usuario', 'ingressos', 'pacotes'])->orderBy('data_venda', 'desc')->get();
        } else {
            $vendas = Venda::with(['usuario', 'ingressos', 'pacotes'])->where('tbUsuario_id_usuario', Auth::id())->orderBy('data_venda', 'desc')->get();
        }
        return view('vendas.index', compact('vendas'));
    }

    public function create()
    {
        $brinquedos = Brinquedo::where('ativa_brinquedo', true)->get();
        $ingressos = Ingresso::where('ativa_ingresso', true)->get();
        $pacotes = Pacote::where('ativa_pacote', true)->with('brinquedos')->get();
        
        $clientes = [];
        if (Auth::user()->hasGerencia()) {
            $clientes = Usuario::where('tipo', 'cliente')->get();
        }

        return view('vendas.create', compact('brinquedos', 'clientes', 'ingressos', 'pacotes'));
    }

    public function getSaldosUsuario(Request $request)
    {
        $id_usuario = $request->id_usuario ?? Auth::id();
        $saldos = UsuarioSaldoPacote::with('pacote.brinquedos')
            ->where('tbUsuario_id_usuario', $id_usuario)
            ->where('quantidade_restante', '>', 0)
            ->get();
            
        return response()->json($saldos);
    }


    public function store(Request $request)
    {
        $request->validate([
            'tipo_compra' => 'required|in:ingressos,pacotes',
            'id_cliente_venda' => 'nullable|exists:tbUsuario,id_usuario'
        ]);

        try {
            DB::beginTransaction();

            $usuarioVenda = Auth::id();
            if (Auth::user()->hasGerencia() && $request->filled('id_cliente_venda')) {
                $usuarioVenda = $request->id_cliente_venda;
            }

            $venda = Venda::create([
                'data_venda' => now()->format('Y-m-d H:i:s'),
                'valor_venda' => 0,
                'tbUsuario_id_usuario' => $usuarioVenda
            ]);

            $total = 0;

            if ($request->tipo_compra === 'pacotes') {
                $request->validate([
                    'id_pacote' => 'required|exists:tbPacote,id_pacote',
                    'qtd_pacote' => 'required|integer|min:1'
                ]);

                $pacote = Pacote::findOrFail($request->id_pacote);
                $qtd = $request->qtd_pacote;
                
                $venda->pacotes()->attach($pacote->id_pacote, ['quantidade_pac' => $qtd]);
                $total += $pacote->valor_pacote * $qtd;

                // Create balance for user
                for($i=0; $i < $qtd; $i++) {
                    UsuarioSaldoPacote::create([
                        'tbUsuario_id_usuario' => $usuarioVenda,
                        'tbPacote_id_pacote' => $pacote->id_pacote,
                        'quantidade_restante' => $pacote->quantidade_ingresso
                    ]);
                }
            } 
            else {
                // Compra de Ingressos / Agendamentos
                $request->validate([
                    'data_venda_agendamento' => 'required|date',
                    'agendamentos' => 'required|array',
                    'agendamentos.*.id_brinquedo' => 'required|exists:tbBrinquedo,id_brinquedo',
                    'agendamentos.*.quantidade' => 'required|integer|min:1',
                    'agendamentos.*.forma_pagamento' => 'required|string'
                ]);

                $dataAgendada = $request->data_venda_agendamento;
                
                // Aggregate financial ingressos to attach at the end
                $ingressosToAttach = [];

                foreach ($request->agendamentos as $agendamentoData) {
                    $brinquedo = Brinquedo::findOrFail($agendamentoData['id_brinquedo']);
                    $qtd = $agendamentoData['quantidade'];
                    $formaPagamento = $agendamentoData['forma_pagamento'];

                    // Process Payment form
                    if (str_starts_with($formaPagamento, 'ingresso_')) {
                        $id_ingresso = str_replace('ingresso_', '', $formaPagamento);
                        $ingresso = Ingresso::findOrFail($id_ingresso);
                        
                        if(!isset($ingressosToAttach[$id_ingresso])) $ingressosToAttach[$id_ingresso] = 0;
                        $ingressosToAttach[$id_ingresso] += $qtd;
                        
                        $total += $ingresso->valor_ingresso * $qtd;
                        
                    } elseif (str_starts_with($formaPagamento, 'saldo_')) {
                        $id_saldo = str_replace('saldo_', '', $formaPagamento);
                        $saldo = UsuarioSaldoPacote::with('pacote.brinquedos')->findOrFail($id_saldo);
                        
                        // Validate user
                        if ($saldo->tbUsuario_id_usuario != $usuarioVenda) {
                            throw new \Exception("Tentativa de uso de pacote de outro usuário.");
                        }
                        
                        // Validate balance
                        if ($saldo->quantidade_restante < $qtd) {
                            throw new \Exception("Saldo insuficiente no pacote selecionado.");
                        }
                        
                        // Validate Day of Week
                        if (!empty($saldo->pacote->dias_semana)) {
                            $diaAgendado = Carbon::parse($dataAgendada)->dayOfWeek;
                            if (!in_array($diaAgendado, $saldo->pacote->dias_semana)) {
                                throw new \Exception("O pacote selecionado não é válido para a data escolhida.");
                            }
                        }
                        
                        // Validate Attraction
                        if ($saldo->pacote->brinquedos->count() > 0) {
                            $allowedIds = $saldo->pacote->brinquedos->pluck('id_brinquedo')->toArray();
                            if (!in_array($brinquedo->id_brinquedo, $allowedIds)) {
                                throw new \Exception("O pacote selecionado não é válido para o brinquedo {$brinquedo->nome_brinquedo}.");
                            }
                        }
                        
                        // Consume balance
                        $saldo->quantidade_restante -= $qtd;
                        $saldo->save();
                    } else {
                        throw new \Exception("Forma de pagamento inválida.");
                    }

                    Agendamento::create([
                        'tbVenda_id_venda' => $venda->id_venda,
                        'tbBrinquedo_id_brinquedo' => $brinquedo->id_brinquedo,
                        'data_agendada' => $dataAgendada,
                        'quantidade' => $qtd
                    ]);
                }
                
                // Attach aggregated ingressos
                foreach($ingressosToAttach as $id_ing => $q) {
                    $venda->ingressos()->attach($id_ing, ['quantidade_ing' => $q]);
                }
            }

            $venda->update(['valor_venda' => $total]);

            DB::commit();
            return redirect()->route('vendas.index')->with('success', 'Operação realizada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erro ao realizar operação: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Venda $venda)
    {
        if (!Auth::user()->hasGerencia() && Auth::id() !== $venda->tbUsuario_id_usuario) {
            abort(403);
        }
        return view('vendas.show', compact('venda'));
    }

    public function relatorio(Request $request)
    {
        if (!Auth::user()->hasGerencia()) abort(403);

        $dataInicial = $request->input('data_inicial', Carbon::now()->subMonth()->format('Y-m-d'));
        $dataFinal = $request->input('data_final', Carbon::now()->format('Y-m-d'));

        if ($dataFinal < $dataInicial) {
            $dataFinal = $dataInicial;
        }

        $vendasQuery = Venda::whereBetween(DB::raw('CAST(data_venda AS DATE)'), [$dataInicial, $dataFinal]);

        $faturamentoTotal = (clone $vendasQuery)->sum('valor_venda');
        $quantidadeVendas = (clone $vendasQuery)->count();

        $topBrinquedos = Agendamento::select('tbBrinquedo.nome_brinquedo', DB::raw('SUM(tbAgendamento.quantidade) as total_usos'))
            ->join('tbVenda', 'tbAgendamento.tbVenda_id_venda', '=', 'tbVenda.id_venda')
            ->join('tbBrinquedo', 'tbAgendamento.tbBrinquedo_id_brinquedo', '=', 'tbBrinquedo.id_brinquedo')
            ->whereBetween(DB::raw('CAST(tbVenda.data_venda AS DATE)'), [$dataInicial, $dataFinal])
            ->groupBy('tbBrinquedo.id_brinquedo', 'tbBrinquedo.nome_brinquedo')
            ->orderByDesc('total_usos')
            ->limit(5)
            ->get();

        $idadeQuery = Venda::select(DB::raw("
            CASE 
                WHEN DATEDIFF(YEAR, tbUsuario.data_nasc, GETDATE()) <= 12 THEN '0-12 anos'
                WHEN DATEDIFF(YEAR, tbUsuario.data_nasc, GETDATE()) BETWEEN 13 AND 17 THEN '13-17 anos'
                WHEN DATEDIFF(YEAR, tbUsuario.data_nasc, GETDATE()) BETWEEN 18 AND 35 THEN '18-35 anos'
                WHEN DATEDIFF(YEAR, tbUsuario.data_nasc, GETDATE()) BETWEEN 36 AND 50 THEN '36-50 anos'
                ELSE '50+ anos'
            END as faixa_etaria
        "), DB::raw('COUNT(DISTINCT tbVenda.tbUsuario_id_usuario) as total_visitantes'))
        ->join('tbUsuario', 'tbVenda.tbUsuario_id_usuario', '=', 'tbUsuario.id_usuario')
        ->whereBetween(DB::raw('CAST(tbVenda.data_venda AS DATE)'), [$dataInicial, $dataFinal])
        ->groupBy(DB::raw("
            CASE 
                WHEN DATEDIFF(YEAR, tbUsuario.data_nasc, GETDATE()) <= 12 THEN '0-12 anos'
                WHEN DATEDIFF(YEAR, tbUsuario.data_nasc, GETDATE()) BETWEEN 13 AND 17 THEN '13-17 anos'
                WHEN DATEDIFF(YEAR, tbUsuario.data_nasc, GETDATE()) BETWEEN 18 AND 35 THEN '18-35 anos'
                WHEN DATEDIFF(YEAR, tbUsuario.data_nasc, GETDATE()) BETWEEN 36 AND 50 THEN '36-50 anos'
                ELSE '50+ anos'
            END
        "))
        ->get();

        $diasSemana = Venda::select(DB::raw('DATEPART(dw, data_venda) as dia_num'), DB::raw('COUNT(id_venda) as total'))
            ->whereBetween(DB::raw('CAST(data_venda AS DATE)'), [$dataInicial, $dataFinal])
            ->groupBy(DB::raw('DATEPART(dw, data_venda)'))
            ->orderBy('dia_num')
            ->get();
            
        $mapDias = [1 => 'Domingo', 2 => 'Segunda', 3 => 'Terça', 4 => 'Quarta', 5 => 'Quinta', 6 => 'Sexta', 7 => 'Sábado'];
        $diasFormatados = [];
        foreach($diasSemana as $dia) {
            $diasFormatados[] = [
                'nome' => $mapDias[$dia->dia_num] ?? 'Outro',
                'total' => $dia->total
            ];
        }

        $faturamentoMes = Venda::select(DB::raw('MONTH(data_venda) as mes'), DB::raw('YEAR(data_venda) as ano'), DB::raw('SUM(valor_venda) as faturamento'))
            ->whereBetween(DB::raw('CAST(data_venda AS DATE)'), [$dataInicial, $dataFinal])
            ->groupBy(DB::raw('YEAR(data_venda)'), DB::raw('MONTH(data_venda)'))
            ->orderBy('ano')->orderBy('mes')
            ->get();
            
        $mapMeses = [1 => 'Jan', 2 => 'Fev', 3 => 'Mar', 4 => 'Abr', 5 => 'Mai', 6 => 'Jun', 7 => 'Jul', 8 => 'Ago', 9 => 'Set', 10 => 'Out', 11 => 'Nov', 12 => 'Dez'];
        $mesesFormatados = [];
        foreach($faturamentoMes as $fm) {
            $mesesFormatados[] = [
                'label' => ($mapMeses[$fm->mes] ?? '') . '/' . $fm->ano,
                'total' => $fm->faturamento
            ];
        }

        return view('vendas.relatorio', compact(
            'dataInicial', 'dataFinal', 'faturamentoTotal', 'quantidadeVendas', 
            'topBrinquedos', 'idadeQuery', 'diasFormatados', 'mesesFormatados'
        ));
    }
}
