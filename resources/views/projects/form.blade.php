<div class="mb-3">
    <label class="form-label">Nombre del proyecto</label>
    <input
        type="text"
        name="name"
        class="form-control"
        value="{{ old('name', $project?->name) }}"
        required
        maxlength="150"
    >
</div>

<div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea
        name="description"
        class="form-control"
        rows="4"
        required
    >{{ old('description', $project?->description) }}</textarea>
</div>

<div class="mb-3">
    <label class="form-label">Responsable</label>
    <input
        type="text"
        name="owner"
        class="form-control"
        value="{{ old('owner', $project?->owner) }}"
        required
        maxlength="120"
    >
</div>

<div class="mb-3">
    <label class="form-label">Estado</label>
    <select name="status" class="form-select" required>
        @foreach(['En desarrollo', 'Terminado', 'En revisión'] as $status)
            <option value="{{ $status }}" @selected(old('status', $project?->status ?? 'En desarrollo') === $status)>
                {{ $status }}
            </option>
        @endforeach
    </select>
</div>

<button type="submit" class="btn btn-primary">
    Guardar proyecto
</button>

<a href="{{ route('projects.index') }}" class="btn btn-secondary">
    Regresar
</a>