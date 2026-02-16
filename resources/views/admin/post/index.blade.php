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
                    <a href="{{ route('admin.post.create') }}" class="btn btn-sm btn-success float-right">Nuevo Posts</a>
                    </div>
                    </div>
                </div>
                <div class="card-body">
                    @include('partials.error')
                    @if (session('success'))
                        <div class="alert alert-success" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Description</th>
                                <th>Categoría</th>
                                <th>Meta Title</th>
                                <th>Meta Description</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($posts as $post)
                                <tr>
                                    <td>{{ $post->id }}</td>
                                    <td>{{ $post->title }}</td>
                                    <td>{{ $post->content }}</td>
                                    <td>{{ $post->category->name }}</td>
                                    <td>{{ $post->meta_title }}</td>
                                    <td>{{ $post->meta_description }}</td>
                                    <td>
                                        <a href="{{ route('admin.post.edit', $post) }}" class="btn btn-sm btn-warning">Editar</a>

                                        <form action="{{ route('admin.post.destroy', $post) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este servicio?')">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
