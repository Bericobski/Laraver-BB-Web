@extends('layouts.app')

@section('maincontent')
<div class="container mx-auto p-4 text-center">
    <h1 class="text-3xl font-bold mb-4">{{ $game->name }}</h1>
    <img src="{{ $game->img_url }}" alt="{{ $game->name }}" class="mx-auto rounded shadow mb-4" style="max-width: 400px;">
    <p class="mb-3">{{ $game->description }}</p>
    

    <form action="{{ route('award_points.vote', ['game' => $game->id, 'category' => $game->fk_award_category ?? 1]) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-primary mt-3">Vote +1</button>
    </form>

    <!-- Points section -->
    @if ($points !== null)
        <p><strong>Points:</strong> {{ $points }}</p>
    @else
        <p><em>No points registered for this game and category.</em></p>
    @endif
    <p><strong>Points:</strong> {{ $game->awardPoint->points ?? 0 }}</p>



    <a href="{{ route('home') }}" class="btn btn-secondary mt-3">Volver</a>



</div>
@endsection