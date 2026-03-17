@extends('layouts.app')

@section('titulo', 'Libros | iBooks Store')

@section('contenido')
<h2 class="text-3xl font-semibold tracking-tight text-gray-900 mb-8">Todos los Libros</h2>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse ($books as $id => $book)
        <a href="{{ route('books.show', ['id' => $id]) }}" class="group block p-8 bg-white rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
            <h3 class="text-xl font-medium text-gray-900 mb-2 group-hover:text-blue-500 transition-colors">
                {{ $book['title'] }}
            </h3>
            <p class="text-sm text-gray-500 mb-1">Edición: {{ $book['edition'] }}</p>
            <p class="text-sm text-gray-500">Páginas: {{ $book['pages'] }}</p>
        </a>
    @empty
        <p class="text-gray-500">No hay libros registrados.</p>
    @endforelse
</div>
@endsection
