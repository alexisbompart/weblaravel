@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Listado de Beneficiarios</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.beneficiario.create') }}" class="btn btn-primary mb-3">Nuevo Beneficiario</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre y Apellido</th>
                <th>Cédula</th>
                <th>Edad</th>
                <th>Teléfono</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($beneficiarios as $beneficiario)
            <tr>
                <td>{{ $beneficiario->id }}</td>
                <td>{{ $beneficiario->nombre_apellido }}</td>
                <td>{{ $beneficiario->cedula }}</td>
                <td>{{ $beneficiario->edad }}</td>
                <td>{{ $beneficiario->telefono }}</td>
                <td>
                    <a href="{{ route('admin.beneficiario.show', $beneficiario) }}" class="btn btn-sm btn-info">Ver</a>
                    <a href="{{ route('admin.beneficiario.edit', $beneficiario) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('admin.beneficiario.destroy', $beneficiario) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este registro?')">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $beneficiarios->links() }}
</div>
@endsection
