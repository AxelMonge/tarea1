@extends('layouts.app')

@section('titulo', $author['author'] . ' | iBooks Store')

@section('contenido')
<div class="max-w-3xl mx-auto bg-white p-12 rounded-3xl shadow-sm border border-gray-100">
    <h2 class="text-4xl font-semibold tracking-tight text-gray-900 mb-6">{{ $author['author'] }}</h2>
    
    <div class="space-y-3 mb-10 text-gray-600 font-light">
        <p><span class="font-medium text-gray-900">Nacionalidad:</span> {{ $author['nationality'] }}</p>
        <p><span class="font-medium text-gray-900">Año de Nacimiento:</span> {{ $author['birth_year'] }}</p>
        <p><span class="font-medium text-gray-900">Áreas de Estudio:</span> {{ $author['fields'] }}</p>
    </div>

    <div class="border-t border-gray-100 pt-8">
        <h4 class="text-lg font-semibold text-gray-800 mb-4">Libros por este autor:</h4>
        <ul class="list-disc list-inside space-y-2">
            @foreach ($author['books'] as $book_id => $book_title)
                <li>
                    <a href="{{ route('books.show', ['id' => $book_id]) }}" class="text-blue-500 hover:text-blue-700 transition-colors">
                        {{ $book_title }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
    
    <div class="mt-12">
        <a href="{{ route('authors.index') }}" class="text-sm text-gray-400 hover:text-gray-900 transition-colors">
            &larr; Volver a todos los autores
        </a>
    </div>
</div>
@endsection
