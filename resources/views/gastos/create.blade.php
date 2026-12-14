@extends('layouts.app')
@section('contenido')
    <h3>Nuevo gasto</h3>
    <form method="POST" action="{{ route('gastos.store') }}">
        @include('gastos._form', ['gasto' => new App\Models\Gasto])
    </form>
@endsection