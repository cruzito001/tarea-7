@extends('layouts.app')

@section('title', 'Editar Actividad')

@section('content')
<h1 class="mb-3">Editar Actividad - {{ $materia->nombre }}</h1>

<div class="card">
    <div class="card-body">
        <form action="{{ route('materias.actividades.update', [$materia, $actividad]) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="tipo" class="form-label">Tipo de actividad</label>
                <select name="tipo" id="tipo" class="form-select @error('tipo') is-invalid @enderror" required>
                    <option value="" disabled>Selecciona un tipo...</option>
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo }}" {{ old('tipo', $actividad->tipo) === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                    @endforeach
                    <option value="otro" {{ !in_array(old('tipo', $actividad->tipo), $tipos) ? 'selected' : '' }}>Otro (especificar abajo)</option>
                </select>
                <input type="text" name="tipo_custom" id="tipo_custom" class="form-control mt-2 @error('tipo') is-invalid @enderror {{ in_array($actividad->tipo, $tipos) ? 'd-none' : '' }}" placeholder="Escribe el tipo de actividad" value="{{ !in_array($actividad->tipo, $tipos) ? $actividad->tipo : '' }}">
                @error('tipo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="calificacion" class="form-label">Calificación (0-100)</label>
                    <input type="number" name="calificacion" id="calificacion" class="form-control @error('calificacion') is-invalid @enderror" step="0.01" min="0" max="100" value="{{ old('calificacion', $actividad->calificacion) }}" required>
                    @error('calificacion')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" name="fecha" id="fecha" class="form-control @error('fecha') is-invalid @enderror" value="{{ old('fecha', $actividad->fecha->format('Y-m-d')) }}" required>
                    @error('fecha')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="descripcion" class="form-label">Descripción / Observaciones <span class="text-muted">(opcional)</span></label>
                <textarea name="descripcion" id="descripcion" rows="3" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $actividad->descripcion) }}</textarea>
                @error('descripcion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Actualizar</button>
                <a href="{{ route('materias.show', $materia) }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
const select = document.getElementById('tipo');
const custom = document.getElementById('tipo_custom');
const initialIsCustom = !{{ json_encode(in_array($actividad->tipo, $tipos)) }};

if (initialIsCustom) {
    custom.classList.remove('d-none');
    custom.required = true;
}

select.addEventListener('change', function() {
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