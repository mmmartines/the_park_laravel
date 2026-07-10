<?php
namespace App\Http\Controllers;

use App\Models\Pacote;
use App\Models\Brinquedo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PacoteController extends Controller
{
    public function index()
    {
        $pacotes = Pacote::with('brinquedos')->get();
        return view('pacotes.index', compact('pacotes'));
    }

    public function create()
    {
        $brinquedos = Brinquedo::where('ativa_brinquedo', true)->get();
        return view('pacotes.create', compact('brinquedos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome_pacote' => 'required|string|min:6|max:45|unique:tbPacote',
            'quantidade_ingresso' => 'required|integer|min:1',
            'valor_pacote' => 'required|numeric|min:0',
            'ativa_pacote' => 'nullable|boolean',
            'dias_semana' => 'nullable|array',
            'dias_semana.*' => 'integer|min:0|max:6',
            'brinquedos' => 'nullable|array',
            'brinquedos.*' => 'exists:tbBrinquedo,id_brinquedo'
        ]);

        try {
            DB::beginTransaction();

            $data['ativa_pacote'] = $request->boolean('ativa_pacote');

            $pacote = Pacote::create($data);

            if (!empty($request->brinquedos)) {
                $pacote->brinquedos()->sync($request->brinquedos);
            }

            DB::commit();
            return redirect()->route('pacotes.index')->with('success', 'Pacote cadastrado com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro ao salvar: ' . $e->getMessage())->withInput();
        }
    }

    public function show(Pacote $pacote)
    {
        return view('pacotes.show', compact('pacote'));
    }

    public function edit(Pacote $pacote)
    {
        $brinquedos = Brinquedo::where('ativa_brinquedo', true)->get();
        $pacote->load('brinquedos');
        return view('pacotes.edit', compact('pacote', 'brinquedos'));
    }

    public function update(Request $request, Pacote $pacote)
    {
        $data = $request->validate([
            'nome_pacote' => 'required|string|min:6|max:45|unique:tbPacote,nome_pacote,' . $pacote->id_pacote . ',id_pacote',
            'quantidade_ingresso' => 'required|integer|min:1',
            'valor_pacote' => 'required|numeric|min:0',
            'ativa_pacote' => 'nullable|boolean',
            'dias_semana' => 'nullable|array',
            'dias_semana.*' => 'integer|min:0|max:6',
            'brinquedos' => 'nullable|array',
            'brinquedos.*' => 'exists:tbBrinquedo,id_brinquedo'
        ]);

        try {
            DB::beginTransaction();

            $data['ativa_pacote'] = $request->boolean('ativa_pacote');

            $pacote->update($data);

            if (!empty($request->brinquedos)) {
                $pacote->brinquedos()->sync($request->brinquedos);
            } else {
                $pacote->brinquedos()->detach();
            }

            DB::commit();
            return redirect()->route('pacotes.index')->with('success', 'Pacote atualizado com sucesso!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Erro ao salvar: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy(Pacote $pacote)
    {
        $pacote->delete();
        return redirect()->route('pacotes.index')->with('success', 'Pacote excluído com sucesso!');
    }
}
