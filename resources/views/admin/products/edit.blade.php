@extends('layouts.admin')

@section('title', 'Modifica prodotto')
@section('heading', 'Modifica prodotto')

@section('content')
    <nav class="mb-4 flex items-center gap-1.5 text-xs text-gray-500" aria-label="Percorso">
        <a href="{{ route('admin.products.index') }}" class="link">Prodotti</a>
        <x-icon name="chevron-right" class="h-3 w-3" />
        <span class="font-medium text-gray-700">{{ $product->name }}</span>
    </nav>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.products.partials.form', ['submitLabel' => 'Salva modifiche'])
    </form>
@endsection
