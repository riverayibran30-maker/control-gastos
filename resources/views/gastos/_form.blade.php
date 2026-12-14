@csrf
<div class="mb-3">
    <label class="form-label">Concepto</label>
    <input type="text" name="concepto" class="form-control @error('concepto') is-invalid @enderror"
           value="{{ old('concepto', $gasto->concepto) }}">
    @error('concepto')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Monto</label>
        <input type="number" step="0.01" name="monto" class="form-control @error('monto') is-invalid @enderror"
               value="{{ old('monto', $gasto->monto) }}">
        @error('monto')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Categoría</label>
        <select name="categoria" class="form-select @error('categoria') is-invalid @enderror">
            <option value="">Seleccione…</option>
            @foreach (App\Models\Gasto::CATEGORIAS as $cat)
                <option value="{{ $cat }}" @selected(old('categoria', $gasto->categoria) === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        @error('categoria')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 mb-3">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" class="form-control @error('fecha') is-invalid @enderror"
               value="{{ old('fecha', $gasto->fecha?->format('Y-m-d')) }}">
        @error('fecha')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<button class="btn btn-primary">Guardar</button>
<a href="{{ route('gastos.index') }}" class="btn btn-outline-secondary">Cancelar</a>