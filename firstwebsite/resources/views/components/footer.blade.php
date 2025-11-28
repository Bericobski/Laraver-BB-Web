{{-- resources/views/components/footer.blade.php --}}
<footer>
    <p>&copy; {{ date('Y') }} MiSitio. Todos los derechos reservados.</p>
    <p>
        <a href="{{ url('/about') }}">Acerca</a>
        <a href="{{ url('/contact') }}">Contacto</a>
    </p>
</footer>
