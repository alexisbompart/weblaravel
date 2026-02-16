@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <b>Editar Página</b>
                    <a href="{{ route('admin.page.index') }}" class="btn btn-secondary btn-sm">Volver</a>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.page.update', $page->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                         <div class="mb-3">
                            <label for="name" class="form-label">Título</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $page->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="content" class="form-label">Contenido</label>
                            <textarea name="content" id="content" class="form-control" rows="5" required>{{ $page->content }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar Página</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
