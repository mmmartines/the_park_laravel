<?php
namespace App\Http\Controllers;

use App\Models\Ingresso;
use Illuminate\Http\Request;

class IngressoController extends Controller
{
    public function index()
    {
        $ingressos = Ingresso::all();
        return view('ingressos.index', compact('ingressos'));
    }

    public function create()
    {
        return view('ingressos.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tipo_ingresso' => 'required|string|max:45|unique:tbIngresso',
            'valor_ingresso' => 'required|numeric|min:0',
            'ativa_ingresso' => 'nullable|boolean',
            'requer_documento' => 'nullable|boolean'
        ]);

        $data['requer_documento'] = $request->boolean('requer_documento');
        $data['ativa_ingresso'] = $request->boolean('ativa_ingresso');

        Ingresso::create($data);
        return redirect()->route('ingressos.index')->with('success', 'Ingresso cadastrado com sucesso!');
    }

    public function show(Ingresso $ingresso)
    {
        return view('ingressos.show', compact('ingresso'));
    }

    public function edit(Ingresso $ingresso)
    {
        return view('ingressos.edit', compact('ingresso'));
    }

    public function update(Request $request, Ingresso $ingresso)
    {
        $data = $request->validate([
            'tipo_ingresso' => 'required|string|max:45|unique:tbIngresso,tipo_ingresso,' . $ingresso->id_ingresso . ',id_ingresso',
            'valor_ingresso' => 'required|numeric|min:0',
            'ativa_ingresso' => 'nullable|boolean',
            'requer_documento' => 'nullable|boolean'
        ]);

        $data['requer_documento'] = $request->boolean('requer_documento');
        $data['ativa_ingresso'] = $request->boolean('ativa_ingresso');

        $ingresso->update($data);
        return redirect()->route('ingressos.index')->with('success', 'Ingresso atualizado com sucesso!');
    }

    public function destroy(Ingresso $ingresso)
    {
        if ($ingresso->pacotes()->exists() || $ingresso->vendas()->exists()) {
            return redirect()->route('ingressos.index')->with('error', 'Este ingresso não pode ser excluído pois está vinculado a pacotes ou vendas.');
        }

        $ingresso->delete();
        return redirect()->route('ingressos.index')->with('success', 'Ingresso excluído com sucesso!');
    }
}
