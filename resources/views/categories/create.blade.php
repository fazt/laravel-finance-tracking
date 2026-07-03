@extends('layouts.app')
@section('title', 'Nueva categoría')
@section('subtitle', 'Crea una categoría para clasificar tus movimientos')

@section('content')
    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('categories.store') }}" class="form-grid">
                @csrf
                @include('categories._form')
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Crear categoría</button>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
