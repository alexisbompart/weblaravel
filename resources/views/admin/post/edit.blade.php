@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <b>Editar Posts</b>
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
                    <form action="{{ route('admin.post.update', $post) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="form-group  ">
                            <label for="title">Título</label>
                            <input type="text" name="title" class="form-control" id="title" value="{{ old('title', $post->title) }}" required>
                        </div>
                        <div class="form-group">
                            <label for="content">Descripción</label>
                            <textarea name="content" class="form-control" id="content" rows="3" required>{{ old('content', $post->content                                                               ) }}</textarea>
                        </div>
                        <div>
                            <label for="category_id">Categoria;</label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $post->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group  ">
                            <label for="meta_title">Meta Title</label>
                            <input type="text" name="meta_title" class="form-control" id="meta_title" value="{{ old('meta_title', $post->meta_title) }}" required>
                        </div>
                        <div class="form-group  ">
                            <label for="meta_description">Meta Description</label>
                            <textarea name="meta_description" class="form-control" id="meta_description" rows="3" required>{{ old('meta_description', $post->meta_description) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label for="image_url">Imagen</label>
                            <input type="file" name="image_url" class="form-control-file" id="image_url">
                            @if($post->image_url)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $post->image_url) }}" alt="{{ $post->title }}" style="max-width: 200px;">
                                </div>
                            @endif
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
