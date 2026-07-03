@extends('layouts.app')
@section('title', 'Editar movimiento')
@section('subtitle', 'Actualiza los datos del movimiento')

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="card-body">
            <form method="POST" action="{{ route('transactions.update', $transaction) }}" class="form-grid">
                @csrf
                @method('PUT')
                @include('transactions._form')
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
