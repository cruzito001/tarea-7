# Contexto del Proyecto

## 2026-05-07 - Sistema de Calificaciones (Grades)

### Descripción
Proyecto Laravel (v13.5.0 / framework v13.8.0) para registrar calificaciones de materias y actividades evaluables.

### Base de datos
- **SQLite** (configurado por defecto en Laravel 11+)
- Tabla `materias`: id, nombre, timestamps
- Tabla `actividades`: id, materia_id, tipo, calificacion (decimal 5,2), fecha, descripcion (nullable), timestamps

### Modelos
- `Materia` → hasMany `Actividad`
- `Actividad` → belongsTo `Materia` (tabla personalizada: `actividades`)

### Controladores
- `MateriaController` — CRUD completo de materias
- `ActividadController` — create, store, edit, update, destroy de actividades (anidadas bajo materias)

### Rutas
- `Route::resource('materias', MateriaController::class)`
- `Route::resource('materias.actividades', ActividadController::class)->only([...])->parameter('actividades', 'actividad')`
- Raíz `/` redirige a `materias.index`

### Vistas (Blade + Bootstrap 5 CDN)
- `layouts/app.blade.php` — layout principal
- `materias/index` — lista de materias con conteo de actividades
- `materias/create` — formulario nueva materia
- `materias/show` — detalle de materia con tabla de actividades y promedio
- `materias/edit` — formulario editar materia
- `actividades/create` — formulario nueva actividad (tipos predefinidos + custom)
- `actividades/edit` — formulario editar actividad

### Tipos de actividad predefinidos
Tarea, Actividad, Quick test, Examen parcial, Examen final, Proyecto, Presentación, Otro (con campo custom)

### Para ejecutar
```bash
cd grades
php artisan serve
```