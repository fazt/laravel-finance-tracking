@extends('layouts.app')
@section('title', 'Editar categoría')
@section('subtitle', 'Actualiza los datos de la categoría')

@section('content')
    <div class="card" style="max-width: 560px;">
        <div class="card-body">
            <form method="POST" action="{{ route('categories.update', $category) }}" class="form-grid">
                @csrf
                @method('PUT')
                @include('categories._form')
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
