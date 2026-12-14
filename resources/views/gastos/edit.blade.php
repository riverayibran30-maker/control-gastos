@extends('layouts.app')
@section('contenido')
    <h3>Editar gasto</h3>
    <form method="POST" action="{{ route('gastos.update', $gasto) }}">
        @method('PUT')
        @include('gastos._form')
    </form>
@endsection