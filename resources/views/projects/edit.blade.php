@extends('projects.layout')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <h2 class="fw-bold mb-4">Actualizar proyecto</h2>

        <form action="{{ route('projects.update', $project) }}" method="POST">
            @csrf
            @method('PUT')

            @include('projects.form')
        </form>
    </div>
</div>

@endsection