@extends('layouts.app')

@section('title', $materia->nombre)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>{{ $materia->nombre }}</h1>
    <div>
        <a href="{{ route('materias.edit', $materia) }}" class="btn btn-outline-secondary btn-sm">Editar materia</a>
        <a href="{{ route('materias.actividades.create', $materia) }}" class="btn btn-primary btn-sm">+ Nueva actividad</a>
    </div>
</div>

<a href="{{ route('materias.index') }}" class="btn btn-outline-primary btn-sm mb-3">&larr; Volver a materias</a>

@if($materia->actividades->isEmpty())
    <div class="alert alert-info">No hay actividades registradas. Agrega una para empezar a registrar calificaciones.</div>
@else
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Calificación</th>
                    <th>Fecha</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($materia->actividades as $actividad)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $actividad->tipo }}</span></td>
                        <td>
                            <span class="fw-bold {{ $actividad->calificacion >= 70 ? 'text-success' : 'text-danger' }}">
                                {{ $actividad->calificacion }}
                            </span>
                        </td>
                        <td>{{ $actividad->fecha->format('d/m/Y') }}</td>
                        <td>{{ $actividad->descripcion ?: '—' }}</td>
                        <td>
                            <a href="{{ route('materias.actividades.edit', [$materia, $actividad]) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                            <form action="{{ route('materias.actividades.destroy', [$materia, $actividad]) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar esta actividad?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <strong>Promedio general:</strong>
            <span class="fs-5 {{ $materia->actividades->avg('calificacion') >= 70 ? 'text-success' : 'text-danger' }}">
                {{ number_format($materia->actividades->avg('calificacion'), 2) }}
            </span>
        </div>
    </div>
@endif
@endsection