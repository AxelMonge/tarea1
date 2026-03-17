@extends('layouts.app')

@section('titulo', 'Autores | iBooks Store')

@section('contenido')
<h2 class="text-3xl font-semibold tracking-tight text-gray-900 mb-8">Todos los Autores</h2>

<div class="space-y-4">
    @forelse ($authors as $id => $author)
        <a href="{{ route('authors.show', ['id' => $id]) }}" class="group block p-8 bg-white rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 border border-gray-100">
            <h3 class="text-xl font-medium text-gray-900 group-hover:text-blue-500 transition-colors">
                {{ $author['author'] }}
            </h3>
        </a>
    @empty
        <p class="text-gray-500">No hay autores registrados.</p>
    @endforelse
</div>
@endsection
