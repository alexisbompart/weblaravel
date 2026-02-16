@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <b>Editar Servicio</b>
                    <div class="btn-group">
                    <a href="{{ route('admin.service.index', $categoryId) }}" class="btn btn-sm btn-danger float-right">X</a>
                    </div>
                </div>
                <div class="card-body">
                    @include('partials.error')
                    <form action="{{ route('admin.service.update', $service) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="title">Título del Servicio </label>
                            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $service->title) }}" required>
                        </div>
                        <div>
                            <label for="description">Descripción del Servicio </label>
                            <textarea name="description" id="description" class="form-control" required>{{ old('description', $service->description) }}</textarea>
                        </div>
                        <div>
                            <label for="price">Precio del Servicio </label>
                            <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $service->price) }}" required>
                        </div>
                        <div>
                            <label for="image_url">URL de la Imagen del Servicio </label>
                            @if ($service->image_url)
                                <div class="mb-2">
                                    <img src="{{ Storage::url($service->image_url) }}" alt="Imagen del servicio" class="img-thumbnail" width="100">
                                </div>
                            @endif
                            <input type="file" name="image_url" id="image_url" class="form-control" value="{{ old('image_url', $service->image_url) }}">
                        </div>
                        <div>
                            <label for="category_id">Categoría</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="meta_title">Meta Title</label>
                            <input type="text" name="meta_title" id="meta_title" class="form-control" value="{{ old('meta_title', $service->meta_title) }}" required>
                        </div>
                        <div>
                            <label for="meta_description">Meta Description</label>
                            <textarea name="meta_description" id="meta_description" class="form-control" required>{{ old('meta_description', $service->meta_description) }}</textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar Servicio</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
