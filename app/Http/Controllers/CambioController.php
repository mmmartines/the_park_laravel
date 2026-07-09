<?php
namespace App\Http\Controllers;

use App\Models\Cambio;
use Illuminate\Http\Request;

class CambioController extends Controller
{
    public function index()
    {
        $cambios = Cambio::all();
        return view('cambios.index', compact('cambios'));
    }

    public function create()
    {
        return view('cambios.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'data_cambio' => 'required|date|unique:tbCambio',
            'valor_dolar' => 'required|numeric|min:0',
            'valor_peso' => 'required|numeric|min:0',
            'valor_euro' => 'required|numeric|min:0',
        ]);

        Cambio::create($data);
        return redirect()->route('cambios.index')->with('success', 'Câmbio cadastrado com sucesso!');
    }

    public function show(Cambio $cambio)
    {
        return view('cambios.show', compact('cambio'));
    }

    public function edit(Cambio $cambio)
    {
        return view('cambios.edit', compact('cambio'));
    }

    public function update(Request $request, Cambio $cambio)
    {
        $data = $request->validate([
            'data_cambio' => 'required|date|unique:tbCambio,data_cambio,' . $cambio->data_cambio . ',data_cambio',
            'valor_dolar' => 'required|numeric|min:0',
            'valor_peso' => 'required|numeric|min:0',
            'valor_euro' => 'required|numeric|min:0',
        ]);

        $cambio->update($data);
        return redirect()->route('cambios.index')->with('success', 'Câmbio atualizado com sucesso!');
    }

    public function destroy(Cambio $cambio)
    {
        $cambio->delete();
        return redirect()->route('cambios.index')->with('success', 'Câmbio excluído com sucesso!');
    }
}
