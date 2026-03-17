@extends('layouts.app')

@section('titulo', 'Inicio | iBooks Store')

@section('contenido')
<div class="text-center py-24">
    <h1 class="text-5xl font-semibold tracking-tight text-gray-900 mb-6">iBooks Biblioteca Virtual</h1>
    <p class="text-xl text-gray-500 font-light mb-10">Explora libros para comenzar.</p>
    
    <div class="flex justify-center space-x-4">
        <a href="{{ route('books.index') }}" class="bg-black text-white px-8 py-3 rounded-full text-sm font-medium hover:bg-gray-800 transition-colors">
            Explorar Libros
        </a>
    </div>
</div>
@endsection
