@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <b>Categorías</b>
                    <div class="btn-group">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-danger float-right">X</a>
                    <a href="{{ route('admin.category.create') }}" class="btn btn-sm btn-success float-right">Nueva Categoría</a>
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
                                <th>Nombre</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>{{ $category->id }}</td>
                                    <td>{{ $category->name }}</td>
                                    <td>
                                        <a href="{{ route('admin.category.edit', $category) }}" class="btn btn-sm btn-warning">Editar</a>
                                        <a href="{{ route('admin.category.show', $category) }}" class="btn btn-sm btn-info">Servicios</a>

                                        <form action="{{ route('admin.category.destroy', $category) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar esta categoría?')">Eliminar</button>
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
