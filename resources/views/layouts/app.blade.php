<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'iBooks Store')</title> <!-- Para esta tarea, decidí hacer views al estilo apple/ishop, usando tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased selection:bg-blue-200">

    <!-- Header -->
    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-200">
        <nav class="max-w-5xl mx-auto px-6 py-4 flex justify-center space-x-12 text-sm font-medium text-gray-600">
            <a href="{{ route('home') }}" class="hover:text-black transition-colors duration-300">Inicio</a>
            <a href="{{ route('books.index') }}" class="hover:text-black transition-colors duration-300">Libros</a>
            <a href="{{ route('authors.index') }}" class="hover:text-black transition-colors duration-300">Autores</a>
            <a href="{{ route('publishers.index') }}" class="hover:text-black transition-colors duration-300">Editoriales</a>
        </nav>
    </header>

    <!-- App -->
    <main class="max-w-5xl mx-auto px-6 py-12 min-h-screen">
        @yield('contenido')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-8 text-center text-xs text-gray-400 mt-12">
        <p>&copy; {{ date('Y') }} iBooks Store. Proyecto Tarea 1.</p>
    </footer>

</body>
</html>
