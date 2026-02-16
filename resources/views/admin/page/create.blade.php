@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <b>Crear Page</b>
                    <a href="{{ route('admin.page.index') }}" class="btn btn-secondary btn-sm">Volver</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.page.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Título</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Contenido</label>
                            <textarea name="content" id="content" class="form-control" rows="5" required>{{ old('content') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Crear Page</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
