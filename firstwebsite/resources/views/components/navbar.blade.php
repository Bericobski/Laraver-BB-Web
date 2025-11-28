<nav class="bg-blue-600 text-white shadow-md">
    <div class="container mx-auto px-4 py-3 flex justify-between items-center">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="">
            MiSitio
        </a>

        <!-- Links -->
        <div class="space-x-4 flex items-center">


            <a href="{{ route('home') }}" class="hover:underline">Inicio</a>
            <a href="{{ route('about') }}" class="hover:underline">Acerca</a>
            <a href="{{ route('contact') }}" class="hover:underline">Contacto</a>
            <!--Users index-->
            <a href="{{ route('users.index') }}" class="hover:underline">Usuarios</a>

            <!-- If the user is not authenticated, in other words, is a guest -->
            @guest
            <a href="{{ route('show.register') }}" class="hover:underline">Registrar</a>
            <a href="{{ route('show.login') }}" class="hover:underline">Iniciar Sesión</a>
            @endguest


            <!-- If the user is authenticated, in other words, is logged -->
            @auth 
                <span class="border-r-2"> Hi there, {{ Auth::user()->name }}</span>


                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="hover:underline">Cerrar Sesión</button>
                </form>
            @endauth
            
        </div>
    </div>
</nav>
