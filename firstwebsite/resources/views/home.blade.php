@extends('layouts.app')








@section('maincontent')
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Bienvenido a THE NEWMANS</h1>
        <p class="mb-4">Esta es la página de inicio de nuestro sitio web.</p>
        <p class="mb-4">Explora nuestro contenido y descubre más sobre nosotros.</p>
    </div>

    <div class="container text-center">
        <h1 class="mb-5">Galería de Juegos por Categoría</h1>

        @foreach($categories as $category)
            <h2 class="mb-4 text-capitalize">{{ str_replace('_', ' ', $category->category) }}</h2>

            <!-- Carrusel por categoría -->
            <div id="carousel-{{ $category->id_category }}" class="carousel slide mb-5" data-bs-ride="carousel">
                <div class="carousel-inner">

                    @foreach($category->games->chunk(3) as $chunkIndex => $gameChunk)
                        <div class="carousel-item {{ $chunkIndex === 0 ? 'active' : '' }}">
                            <div class="d-flex justify-content-center gap-3">

                                @foreach($gameChunk as $game)
                                    <a href="{{ route('games.show', $game->id) }}" 
                                    class="text-decoration-none text-dark"
                                    style="cursor: pointer;">
                                        <div class="card shadow p-3" style="width: 18rem;">
                                            <img src="{{ $game->img_url }}" class="card-img-top" alt="{{ $game->name }}">
                                            <div class="card-body">
                                                <h5 class="card-title">{{ $game->name }}</h5>
                                                <p class="card-text">{{ $game->description }}</p>
                                            </div>
                                        </div>
                                    </a>
                                @endforeach

                            </div>
                        </div>
                    @endforeach

                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carousel-{{ $category->id_category }}" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carousel-{{ $category->id_category }}" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        @endforeach
    </div>






@endsection


@section('footer')
    @include('components.footer')
@endsection