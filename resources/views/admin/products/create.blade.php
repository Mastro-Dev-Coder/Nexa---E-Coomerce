@extends('layouts.admin')

@section('title', 'Nuovo prodotto')
@section('heading', 'Nuovo prodotto')

@section('content')
    <nav class="mb-4 flex items-center gap-1.5 text-xs text-gray-500" aria-label="Percorso">
        <a href="{{ route('admin.products.index') }}" class="link">Prodotti</a>
        <x-icon name="chevron-right" class="h-3 w-3" />
        <span class="font-medium text-gray-700">Nuovo</span>
    </nav>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.products.partials.form', ['submitLabel' => 'Crea prodotto'])
    </form>
@endsection
