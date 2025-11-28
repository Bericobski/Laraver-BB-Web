@extends('layouts.app')
@vite('resources/css/app.css')

@section('maincontent')
    <h1>Iniciar Sesión</h1>
    
        <div class="min-h-screen flex items-center justify-center bg-gray-900">
            <form action="{{ route('login') }}" method="POST" class="bg-gray-800 p-8 rounded-xl shadow-lg w-full max-w-md">
                @csrf

                <h2 class="text-2xl font-bold mb-6 text-center text-white">Login</h2>

                <label for="email" class="block text-white mb-2">Email:</label>
                <input type="email" id="email" name="email" required value="{{ old('email') }}"
                    class="w-full p-2 mb-4 rounded-lg border border-gray-600 bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">

                <label for="password" class="block text-white mb-2">Password:</label>
                <input type="password" id="password" name="password" required
                    class="w-full p-2 mb-6 rounded-lg border border-gray-600 bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-blue-500">

                <button type="submit" class="btn w-full">Boton Login</button>

                @if ($errors->any())
                    <div class="mt-4 p-4 bg-red-100 text-red-700 rounded-lg">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li class="my-2">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>  
                @endif
            </form>
        </div>






@endsection
@section('footer')
    <p>CRUD de Usuarios - © THE NEWMANS</p>
@endsection