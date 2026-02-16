@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <b>Usuarios</b>
                    <div class="btn-group">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-danger float-right">X</a>
                    <a href="{{ route('admin.user.create') }}" class="btn btn-sm btn-success float-right">Nuevo Usuario</a>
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
                                <th>Email</th>
                                <th>Roles</th>
                                <th>Permisos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($users as $user)
                                <tr>
                                    <td>{{ $user->id }}</td>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ implode(', ', $user->getRoleNames()->toArray()) }}</td>
                                    <td>{{ implode(', ', $user->getPermissionsViaRoles()->pluck('name')->toArray()) }}
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.user.edit', $user) }}" class="btn btn-sm btn-warning">Editar</a>

                                        <form action="{{ route('admin.user.destroy', $user) }}" method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">Eliminar</button>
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
