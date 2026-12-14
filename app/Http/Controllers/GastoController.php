<?php

namespace App\Http\Controllers;

use App\Models\Gasto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GastoController extends Controller
{
    private function reglas(): array
    {
        return [
            'concepto'  => ['required', 'string', 'max:255'],
            'monto'     => ['required', 'numeric', 'min:0.01'],
            'categoria' => ['required', Rule::in(Gasto::CATEGORIAS)],
            'fecha'     => ['required', 'date'],
        ];
    }

    public function index()
    {
        $gastos = Gasto::orderByDesc('fecha')->get();
        $total = $gastos->sum('monto');
        return view('gastos.index', compact('gastos', 'total'));
    }

    public function create()
    {
        return view('gastos.create');
    }

    public function store(Request $request)
    {
        Gasto::create($request->validate($this->reglas()));
        return redirect()->route('gastos.index')->with('ok', 'Gasto registrado.');
    }

    public function show(Gasto $gasto)
    {
        return redirect()->route('gastos.edit', $gasto);
    }

    public function edit(Gasto $gasto)
    {
        return view('gastos.edit', compact('gasto'));
    }

    public function update(Request $request, Gasto $gasto)
    {
        $gasto->update($request->validate($this->reglas()));
        return redirect()->route('gastos.index')->with('ok', 'Gasto actualizado.');
    }

    public function destroy(Gasto $gasto)
    {
        $gasto->delete();
        return redirect()->route('gastos.index')->with('ok', 'Gasto eliminado.');
    }
}