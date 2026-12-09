@extends('projects.layout')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold">Proyectos formativos</h1>
        <p class="text-muted">Administración de proyectos ADSO.</p>
    </div>

    <a href="{{ route('projects.create') }}" class="btn btn-primary">
        Registrar proyecto
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Proyecto</th>
                        <th>Responsable</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>{{ $project->id }}</td>
                            <td>
                                <strong>{{ $project->name }}</strong>
                                <div class="small text-muted">
                                    {{ $project->description }}
                                </div>
                            </td>
                            <td>{{ $project->owner }}</td>
                            <td>
                                <span class="badge text-bg-info">
                                    {{ $project->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('projects.edit', $project) }}" class="btn btn-sm btn-warning">
                                    Editar
                                </a>

                                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Desea eliminar este proyecto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                Todavía no hay proyectos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection