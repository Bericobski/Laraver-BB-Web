@extends('layouts.app')








@section('maincontent')
    <div class="container mx-auto p-4">
        <h1 class="text-3xl font-bold mb-4">Bienvenido a THE NEWMANS</h1>
        <p class="mb-4">Esta es la página de usuario de nuestro sitio web.</p>
        <p class="mb-4">Explora nuestro contenido y descubre más sobre nosotros.</p>
    </div>
@endsection


@section('footer')
    @include('components.footer')
@endsection