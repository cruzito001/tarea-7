@extends('layouts.app')

@section('title', 'Materias')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Mis Materias</h1>
    <a href="{{ route('materias.create') }}" class="btn btn-primary">+ Nueva Materia</a>
</div>

@if($materias->isEmpty())
    <div class="alert alert-info">No tienes materias registradas. Agrega una para empezar.</div>
@else
    <div class="row">
        @foreach($materias as $materia)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $materia->nombre }}</h5>
                        <p class="card-text text-muted">{{ $materia->actividades_count }} actividad(es)</p>
                    </div>
                    <div class="card-footer bg-transparent d-flex justify-content-between">
                        <a href="{{ route('materias.show', $materia) }}" class="btn btn-sm btn-outline-primary">Ver calificaciones</a>
                        <div>
                            <a href="{{ route('materias.edit', $materia) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                            <form action="{{ route('materias.destroy', $materia) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar esta materia y todas sus calificaciones?')">Eliminar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection