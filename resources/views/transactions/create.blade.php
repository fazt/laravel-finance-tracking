@extends('layouts.app')
@section('title', 'Nuevo movimiento')
@section('subtitle', 'Registra un ingreso o un gasto')

@section('content')
    <div class="card" style="max-width: 640px;">
        <div class="card-body">
            <form method="POST" action="{{ route('transactions.store') }}" class="form-grid">
                @csrf
                @include('transactions._form')
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar movimiento</button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
