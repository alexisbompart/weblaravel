@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <b>Crear Posts</b>
                    <div class="btn-group">
                    <a href="{{ route('admin.post.index') }}" class="btn btn-sm btn-danger float-right">X</a>
                    </div>
                </div>
                <div class="card-body">
                    @include('partials.error')
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('admin.post.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="title">Título</label>
                            <input type="text" name="title" class="form-control" id="title" value="{{ old('title') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="content">Descripción</label>
                            <textarea name="content" class="form-control" id="content" rows="3" required>{{ old('content') }}</textarea>
                        </div>
                        <div>
                            <label for="category_id">Categoria;</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="meta_title">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" id="meta_title" value="{{ old('meta_title') }}" required>
                        </div>
                        <div class="form-group">
                            <label for="meta_description">Meta Description</label>
                            <textarea name="meta_description" class="form-control" id="meta_description" rows="3" required>{{ old('meta_description') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="image_url">Imagen</label>
                            <input type="file" name="image_url" id="image_url" class="form-control" value="{{ old('image_url') }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Crear Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
