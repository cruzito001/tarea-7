@extends('layouts.app')

@section('title', 'Nueva Actividad')

@section('content')
<h1 class="mb-3">Nueva Actividad - {{ $materia->nombre }}</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('materias.actividades.store', $materia) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo de actividad</label>
                <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                    <option value="" disabled selected>Selecciona un tipo...</option>
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo }}" {{ old('tipo') === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                    @endforeach
                    <option value="otro" {{ old('tipo') === 'otro' ? 'selected' : '' }}>Otro (especificar abajo)</option>
                </select>
                <input type="text" name="tipo_custom" id="tipo_custom" class="form-control mt-2 d-none @error('tipo') is-invalid @enderror" placeholder="Escribe el tipo de actividad">
                @error('tipo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="calificacion" class="form-label">Calificación (0-100)</label>
                    <input type="number" name="calificacion" id="calificacion" class="form-control @error('calificacion') is-invalid @enderror" step="0.01" min="0" max="100" value="{{ old('calificacion') }}" required>
                    @error('calificacion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" name="fecha" id="fecha" class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha', now()->format('Y-m-d')) }}" required>
                    @error('fecha')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción / Observaciones <span class="text-muted">(opcional)</span></label>
                <textarea name="descripcion" id="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion') }}</textarea>
                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Guardar</button>
                <a href="{{ route('materias.show', $materia) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('tipo').addEventListener('change', function() {
    const custom = document.getElementById('tipo_custom');
    if (this.value === 'otro') {
        custom.classList.remove('d-none');
        custom.required = true;
    } else {
        custom.classList.add('d-none');
        custom.required = false;
        custom.value = '';
    }
});

document.querySelector('form').addEventListener('submit', function() {
    const select = document.getElementById('tipo');
    const custom = document.getElementById('tipo_custom');
    if (select.value === 'otro' && custom.value.trim()) {
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'tipo';
        hidden.value = custom.value.trim();
        this.appendChild(hidden);
        select.removeAttribute('name');
    }
});
</script>
@endsection