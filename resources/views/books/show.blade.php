@extends('layouts.app')

@section('titulo', $book['title'] . ' | iBooks Store')

@section('contenido')
<div class="max-w-3xl mx-auto bg-white p-12 rounded-3xl shadow-sm border border-gray-100">
    <h2 class="text-4xl font-semibold tracking-tight text-gray-900 mb-6">{{ $book['title'] }}</h2>
    
    <div class="space-y-3 mb-10 text-gray-600 font-light">
        <p><span class="font-medium text-gray-900">Edición:</span> {{ $book['edition'] }}</p>
        <p><span class="font-medium text-gray-900">Copyright:</span> {{ $book['copyright'] }}</p>
        <p><span class="font-medium text-gray-900">Idioma:</span> {{ $book['language'] }}</p>
        <p><span class="font-medium text-gray-900">Páginas:</span> {{ $book['pages'] }}</p>
    </div>

    <div class="flex flex-col sm:flex-row sm:space-x-8 space-y-4 sm:space-y-0 border-t border-gray-100 pt-8">
        <a href="{{ route('authors.show', ['id' => $book['author_id']]) }}" class="text-blue-500 hover:text-blue-700 font-medium transition-colors flex items-center">
            Ver Autor del Libro &rarr;
        </a>
        <a href="{{ route('publishers.show',['id' => $book['publisher_id']]) }}" class="text-blue-500 hover:text-blue-700 font-medium transition-colors flex items-center">
            Ver Editorial &rarr;
        </a>
    </div>
    
    <div class="mt-12">
        <a href="{{ route('books.index') }}" class="text-sm text-gray-400 hover:text-gray-900 transition-colors">
            &larr; Volver a todos los libros
        </a>
    </div>
</div>
@endsection
