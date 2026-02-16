@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <b>Crear Page</b>
                    <div class="btn-group">
                    <a href="{{ route('admin.page.index') }}" class="btn btn-sm btn-danger float-right">X</a>
                    <a href="{{ route('admin.page.create') }}" class="btn btn-sm btn-success float-right">Nuevo Page</a>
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
                                <th>Content</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pages as $page)
                                <tr>
                                    <td>{{ $page->id }}</td>
                                    <td>{{ $page->name }}</td>
                                    <td>{{ $page->content }}</td>
                                    <td>
                                        <a href="{{ route('admin.page.edit', $page) }}" class="btn btn-sm btn-warning">Editar</a>

                                        <form action="{{ route('admin.page.destroy', $page) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este page?')">Eliminar</button>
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
