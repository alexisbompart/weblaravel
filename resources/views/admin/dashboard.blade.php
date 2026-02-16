@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <h1 class="text-center">
                DASHBOARD - ADMIN
            </h1>
        </div>
        <div class="col-sm-3">
            <div class="card">
                <div class="card-body">
                    Gestor de Usuarios
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.user.index') }}" class="btn btn-dark w-100">Usuarios</a>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card">
                <div class="card-body">
                    Gestor de Categoria
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.category.index') }}" class="btn btn-dark w-100">Categorías</a>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card">
                <div class="card-body">
                    Gestor de Posts
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.post.index') }}" class="btn btn-dark w-100">Posts</a>
            </div>
        </div>
        <div class="col-sm-3">
            <div class="card">
                <div class="card-body">
                    Gestor de Páginas
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.page.index') }}" class="btn btn-dark w-100">Páginas</a>
            </div>
        </div>
        <p></p>
        <div class="col-sm-3">
            <div class="card">
                <div class="card-body">
                    Gestor de Beneficiario
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('admin.beneficiario.index') }}" class="btn btn-dark w-100">Páginas</a>
            </div>
        </div>
    </div>
</div>
@endsection
