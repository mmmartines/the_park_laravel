<?php
namespace App\Http\Controllers;

use App\Models\Venda;
use App\Models\Usuario;
use App\Models\Brinquedo;
use App\Models\EscalaBrinquedo;
use App\Models\Agendamento;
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
        $brinquedos = Brinquedo::where('ativa_brinquedo', true)->with('ingresso')->get();
        $clientes = [];
        if (Auth::user()->hasGerencia()) {
            $clientes = Usuario::where('tipo', 'cliente')->get();
        }
        return view('vendas.create', compact('brinquedos', 'clientes'));
    }

    public function getHorariosDisponiveis(Request $request)
    {
        $request->validate([
            'id_brinquedo' => 'required|exists:tbBrinquedo,id_brinquedo',
            'data' => 'required|date'
        ]);

        $brinquedo = Brinquedo::findOrFail($request->id_brinquedo);
        $data = Carbon::parse($request->data);
        $diaSemana = $data->dayOfWeek;

        $escalas = EscalaBrinquedo::where('tbBrinquedo_id_brinquedo', $brinquedo->id_brinquedo)
            ->where('dia_semana', $diaSemana)
            ->get();

        $horarios = [];
        $sessao = $brinquedo->sessao_brinquedo;
        $capacidade = $brinquedo->capacidade_brinquedo;

        foreach ($escalas as $escala) {
            $inicio = Carbon::parse($escala->horario_inicio);
            $fim = Carbon::parse($escala->horario_fim);

            while ($inicio->copy()->addMinutes($sessao)->lte($fim)) {
                $horarioStr = $inicio->format('H:i');
                
                $ocupadas = Agendamento::where('tbBrinquedo_id_brinquedo', $brinquedo->id_brinquedo)
                    ->where('data_agendada', $data->format('Y-m-d'))
                    ->where('horario_agendado', $horarioStr . ':00')
                    ->sum('quantidade');

                $disponiveis = $capacidade - $ocupadas;

                if ($disponiveis > 0) {
                    $horarios[] = [
                        'horario' => $horarioStr,
                        'disponiveis' => $disponiveis
                    ];
                }

                $inicio->addMinutes($sessao);
            }
        }

        return response()->json($horarios);
    }

    public function store(Request $request)
    {
        $request->validate([
            'data_venda' => 'required|date',
            'agendamentos' => 'required|array',
            'agendamentos.*.id_brinquedo' => 'required|exists:tbBrinquedo,id_brinquedo',
            'agendamentos.*.horario' => 'required|date_format:H:i',
            'agendamentos.*.quantidade' => 'required|integer|min:1',
            'id_cliente_venda' => 'nullable|exists:tbUsuario,id_usuario'
        ]);

        try {
            DB::beginTransaction();

            $total = 0;
            $usuarioVenda = Auth::id();

            if (Auth::user()->hasGerencia() && $request->filled('id_cliente_venda')) {
                $usuarioVenda = $request->id_cliente_venda;
            }

            $venda = Venda::create([
                'data_venda' => now()->format('Y-m-d H:i:s'),
                'valor_venda' => 0,
                'tbUsuario_id_usuario' => $usuarioVenda
            ]);

            $dataAgendada = $request->data_venda;

            foreach ($request->agendamentos as $agendamentoData) {
                $brinquedo = Brinquedo::with('ingresso')->findOrFail($agendamentoData['id_brinquedo']);
                $horario = $agendamentoData['horario'] . ':00';
                $qtd = $agendamentoData['quantidade'];

                $ocupadas = Agendamento::where('tbBrinquedo_id_brinquedo', $brinquedo->id_brinquedo)
                    ->where('data_agendada', $dataAgendada)
                    ->where('horario_agendado', $horario)
                    ->sum('quantidade');

                if (($ocupadas + $qtd) > $brinquedo->capacidade_brinquedo) {
                    throw new \Exception("A capacidade do brinquedo {$brinquedo->nome_brinquedo} as {$agendamentoData['horario']} foi excedida.");
                }

                Agendamento::create([
                    'tbVenda_id_venda' => $venda->id_venda,
                    'tbBrinquedo_id_brinquedo' => $brinquedo->id_brinquedo,
                    'data_agendada' => $dataAgendada,
                    'horario_agendado' => $horario,
                    'quantidade' => $qtd
                ]);

                if ($brinquedo->ingresso) {
                    $venda->ingressos()->attach($brinquedo->ingresso->id_ingresso, ['quantidade_ing' => $qtd]);
                    $total += $brinquedo->ingresso->valor_ingresso * $qtd;
                }
            }

            $venda->update(['valor_venda' => $total]);

            DB::commit();
            return redirect()->route('vendas.index')->with('success', 'Compra realizada com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Erro ao realizar venda: ' . $e->getMessage()])->withInput();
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
