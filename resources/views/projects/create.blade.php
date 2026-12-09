@extends('projects.layout')

@section('content')

<div class="card shadow-sm border-0">
    <div class="card-body p-4">
        <h2 class="fw-bold mb-4">Registrar proyecto</h2>

        <form action="{{ route('projects.store') }}" method="POST">
            @csrf

            @include('projects.form', ['project' => null])
        </form>
    </div>
</div>

@endsection