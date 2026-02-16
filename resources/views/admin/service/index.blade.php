@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <b>Servicios</b>
                    <div class="btn-group">
                    <a href="{{ route('admin.category.index') }}" class="btn btn-sm btn-danger float-right">X</a>
                    <a href="{{ route('admin.service.create', $categoryId) }}" class="btn btn-sm btn-success float-right">Nuevo Servicio</a>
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
                                <th>Precio</th>
                                <th>Meta Title</th>
                                <th>Meta Description</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($services as $service)
                                <tr>
                                    <td>{{ $service->id }}</td>
                                    <td>{{ $service->title }}</td>
                                    <td>{{ $service->description }}</td>
                                    <td>{{ $service->category->name }}</td>
                                    <td>{{ $service->price }}</td>
                                    <td>{{ $service->meta_title }}</td>
                                    <td>{{ $service->meta_description }}</td>
                                    <td>
                                        <a href="{{ route('admin.service.edit', $service) }}" class="btn btn-sm btn-warning">Editar</a>

                                        <form action="{{ route('admin.service.destroy', $service) }}" method="POST" style="display:inline-block;">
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
