@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div></div>
                <div class="card-header d-flex justify-content-between">
                    <b>Actualizar Categoría</b>
                    <div>
                        <a href="{{ route('admin.category.index') }}" class="btn btn-sm btn-danger float-right">X</a>
                    </div>
                </div>
                <div class="card-body">
                    @include('partials.error')
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre de la Categoría</label>
                            <input type="text" placeholder="Nombre de la Categoria" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Descripción</label>
                            <textarea class="form-control" placeholder="Descripción" id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="image_category" class="form-label">URL de la Imagen</label>
                            <input type="file" placeholder="URL de la Imagen" class="form-control" id="image_category" name="image_category" value="{{ old('image_category', $category->image_category) }}">
                        </div>
                        <div class="mb-3">
                            <label for="meta_title" class="form-label">Meta Title</label>
                            <input type="text" placeholder="Meta Title" class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}">
                        </div>
                        <div class="mb-3">
                            <label for="meta_description" class="form-label">Meta Description</label>
                            <textarea class="form-control" placeholder="Meta Description" id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $category->meta_description) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar Categoría</button>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
