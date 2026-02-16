@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Carousel -->
    <div id="categoryCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach ($categories as $key => $category)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img src="{{ asset('storage/' . $category->image_category) }}" class="d-block w-100" alt="{{ $category->name }}" style="height: 400px; object-fit: cover;">
                    <div class="carousel-caption d-none d-md-block">
                        <h5>{{ $category->name }}</h5>
                    </div>
                     <img src="{{ Storage::url($category->image_category) }}" alt="Imagen del servicio" class="img-thumbnail" width="100">
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#categoryCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#categoryCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Grid de categorías -->
    <div class="row">
        @foreach ($categories as $category)
            <div class="col-sm-4 mb-3">
                <div class="card h-100">
                    <img src="{{ asset('storage/' . $category->image_category) }}" class="card-img-top" alt="{{ $category->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <a href="#" class="btn btn-primary">Ver más</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
