<?php
namespace App\Http\Controllers;

use App\Models\Brinquedo;
use App\Models\Ingresso;
use App\Models\EscalaBrinquedo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BrinquedoController extends Controller
{
    public function index()
    {
        $brinquedos = Brinquedo::with('ingresso')->get();
        return view('brinquedos.index', compact('brinquedos'));
    }

    public function create()
    {
        $ingressos = Ingresso::where('ativa_ingresso', true)->get();
        return view('brinquedos.create', compact('ingressos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome_brinquedo' => 'required|string|min:6|max:45|unique:tbBrinquedo',
            'imagem_brinquedo' => 'nullable|image|max:2048',
            'sessao_brinquedo' => 'required|integer',
            'capacidade_brinquedo' => 'required|integer|min:1',
            'tbIngresso_id_ingresso' => 'required|exists:tbIngresso,id_ingresso',
            'escalas' => 'nullable|array',
            'escalas.*.dia_semana' => 'required|integer|min:0|max:6',
            'escalas.*.horario_inicio' => 'required|date_format:H:i',
            'escalas.*.horario_fim' => 'required|date_format:H:i|after:escalas.*.horario_inicio',
        ]);

        try {
            DB::beginTransaction();

            if ($request->hasFile('imagem_brinquedo')) {
                $data['imagem_brinquedo'] = $request->file('imagem_brinquedo')->store('brinquedos', 'public');
            }

            $brinquedo = Brinquedo::create($data);

            if (!empty($data['escalas'])) {
                foreach ($data['escalas'] as $escala) {
                    EscalaBrinquedo::create([
                        'tbBrinquedo_id_brinquedo' => $brinquedo->id_brinquedo,
                        'dia_semana' => $escala['dia_semana'],
                        'horario_inicio' => $escala['horario_inicio'],
                        'horario_fim' => $escala['horario_fim']
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('brinquedos.index')->with('success', 'Brinquedo cadastrado com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro ao salvar: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Brinquedo $brinquedo)
    {
        return view('brinquedos.show', compact('brinquedo'));
    }

    public function edit(Brinquedo $brinquedo)
    {
        $ingressos = Ingresso::where('ativa_ingresso', true)->get();
        $escalas = EscalaBrinquedo::where('tbBrinquedo_id_brinquedo', $brinquedo->id_brinquedo)->get();
        return view('brinquedos.edit', compact('brinquedo', 'ingressos', 'escalas'));
    }

    public function update(Request $request, Brinquedo $brinquedo)
    {
        $data = $request->validate([
            'nome_brinquedo' => 'required|string|min:6|max:45|unique:tbBrinquedo,nome_brinquedo,' . $brinquedo->id_brinquedo . ',id_brinquedo',
            'imagem_brinquedo' => 'nullable|image|max:2048',
            'sessao_brinquedo' => 'required|integer',
            'capacidade_brinquedo' => 'required|integer|min:1',
            'tbIngresso_id_ingresso' => 'required|exists:tbIngresso,id_ingresso',
            'escalas' => 'nullable|array',
            'escalas.*.dia_semana' => 'required|integer|min:0|max:6',
            'escalas.*.horario_inicio' => 'required|date_format:H:i',
            'escalas.*.horario_fim' => 'required|date_format:H:i|after:escalas.*.horario_inicio',
        ]);

        try {
            DB::beginTransaction();

            if ($request->hasFile('imagem_brinquedo')) {
                if ($brinquedo->imagem_brinquedo) {
                    Storage::disk('public')->delete($brinquedo->imagem_brinquedo);
                }
                $data['imagem_brinquedo'] = $request->file('imagem_brinquedo')->store('brinquedos', 'public');
            }

            $brinquedo->update($data);

            // Atualizar escalas (remover antigas e inserir novas)
            EscalaBrinquedo::where('tbBrinquedo_id_brinquedo', $brinquedo->id_brinquedo)->delete();
            
            if (!empty($data['escalas'])) {
                foreach ($data['escalas'] as $escala) {
                    EscalaBrinquedo::create([
                        'tbBrinquedo_id_brinquedo' => $brinquedo->id_brinquedo,
                        'dia_semana' => $escala['dia_semana'],
                        'horario_inicio' => $escala['horario_inicio'],
                        'horario_fim' => $escala['horario_fim']
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('brinquedos.index')->with('success', 'Brinquedo alterado com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro ao salvar: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Brinquedo $brinquedo)
    {
        if ($brinquedo->imagem_brinquedo) {
            Storage::disk('public')->delete($brinquedo->imagem_brinquedo);
        }
        $brinquedo->delete();
        return redirect()->route('brinquedos.index')->with('success', 'Brinquedo excluido com sucesso!');
    }
}
