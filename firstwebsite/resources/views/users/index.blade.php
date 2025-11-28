@extends('layouts.app')



@section('maincontent')
<div class="container mt-4 mx-auto w-fit">
    <h1 class="text-center">Lista de Usuarios</h1>

    {{-- Mensaje de éxito --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto mt-6">
    <table class="min-w-full border border-gray-200 bg-white rounded-lg shadow-md">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">ID</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">Nombre</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-700 border-b">Email</th>
                <th class="px-4 py-3 text-center text-sm font-semibold text-gray-700 border-b">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
                <tr class="hover:bg-gray-50 even:bg-gray-50 transition-colors">
                    <td class="px-4 py-3 text-sm text-gray-800 border-b">{{ $user->id }}</td>
                    <td class="px-4 py-3 text-sm text-gray-800 border-b truncate">{{ $user->name }}</td>
                    <td class="px-4 py-3 text-sm text-gray-800 border-b truncate">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-center border-b">
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" 
                            onsubmit="return confirm('¿Seguro que querés eliminar este usuario?');" 
                            class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="px-3 py-1 text-sm font-medium text-white bg-red-500 rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-1 transition">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>


    @if ($users->isEmpty())
        <p class="text-muted">No hay usuarios registrados.</p>
    @endif
</div>
@endsection


@section('footer')
    <p>CRUD de Usuarios - © THE NEWMANS</p>
@endsection