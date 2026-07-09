<?php
namespace App\Http\Controllers;

use App\Models\Pacote;
use App\Models\Ingresso;
use Illuminate\Http\Request;

class PacoteController extends Controller
{
    public function index()
    {
        $pacotes = Pacote::with('ingresso')->get();
        return view('pacotes.index', compact('pacotes'));
    }

    public function create()
    {
        $ingressos = Ingresso::where('ativa_ingresso', true)->get();
        return view('pacotes.create', compact('ingressos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome_pacote' => 'required|string|min:6|max:45|unique:tbPacote',
            'quantidade_ingresso' => 'required|integer|min:1',
            'valor_pacote' => 'required|numeric|min:0',
            'ativa_pacote' => 'nullable|boolean',
            'tbIngresso_id_ingresso' => 'required|exists:tbIngresso,id_ingresso',
        ]);

        Pacote::create($data);
        return redirect()->route('pacotes.index')->with('success', 'Pacote cadastrado com sucesso!');
    }

    public function show(Pacote $pacote)
    {
        return view('pacotes.show', compact('pacote'));
    }

    public function edit(Pacote $pacote)
    {
        $ingressos = Ingresso::where('ativa_ingresso', true)->get();
        return view('pacotes.edit', compact('pacote', 'ingressos'));
    }

    public function update(Request $request, Pacote $pacote)
    {
        $data = $request->validate([
            'nome_pacote' => 'required|string|min:6|max:45|unique:tbPacote,nome_pacote,' . $pacote->id_pacote . ',id_pacote',
            'quantidade_ingresso' => 'required|integer|min:1',
            'valor_pacote' => 'required|numeric|min:0',
            'ativa_pacote' => 'nullable|boolean',
            'tbIngresso_id_ingresso' => 'required|exists:tbIngresso,id_ingresso',
        ]);

        $pacote->update($data);
        return redirect()->route('pacotes.index')->with('success', 'Pacote atualizado com sucesso!');
    }

    public function destroy(Pacote $pacote)
    {
        $pacote->delete();
        return redirect()->route('pacotes.index')->with('success', 'Pacote excluído com sucesso!');
    }
}
