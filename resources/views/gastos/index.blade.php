@extends('layouts.app')
@section('contenido')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Mis gastos</h3>
        <a href="{{ route('gastos.create') }}" class="btn btn-primary">+ Nuevo gasto</a>
    </div>
    <table class="table table-striped bg-white">
        <thead>
            <tr><th>Fecha</th><th>Concepto</th><th>Categoría</th><th class="text-end">Monto</th><th></th></tr>
        </thead>
        <tbody>
        @forelse ($gastos as $g)
            <tr>
                <td>{{ $g->fecha->format('d/m/Y') }}</td>
                <td>{{ $g->concepto }}</td>
                <td>{{ $g->categoria }}</td>
                <td class="text-end">${{ number_format($g->monto, 0, ',', '.') }}</td>
                <td class="text-end">
                    <a href="{{ route('gastos.edit', $g) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    <form method="POST" action="{{ route('gastos.destroy', $g) }}" class="d-inline"
                          onsubmit="return confirm('¿Eliminar este gasto?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted">Aún no hay gastos.</td></tr>
        @endforelse
        </tbody>
        <tfoot>
            <tr class="fw-bold">
                <td colspan="3" class="text-end">Total</td>
                <td class="text-end">${{ number_format($total, 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
@endsection