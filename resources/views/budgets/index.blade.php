@extends('layouts.app')
@section('title', 'Presupuestos')
@section('subtitle', 'Controla cuánto gastas por categoría')

@section('content')
    @php
        $meses = [1=>'Enero',2=>'Febrero',3=>'Marzo',4=>'Abril',5=>'Mayo',6=>'Junio',7=>'Julio',8=>'Agosto',9=>'Septiembre',10=>'Octubre',11=>'Noviembre',12=>'Diciembre'];
    @endphp

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('budgets.index') }}" class="filter-bar">
                <div class="field">
                    <label>Mes</label>
                    <select name="month" onchange="this.form.submit()">
                        @foreach ($meses as $num => $nombre)
                            <option value="{{ $num }}" {{ $month === $num ? 'selected' : '' }}>{{ $nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Año</label>
                    <select name="year" onchange="this.form.submit()">
                        @for ($y = now()->year - 2; $y <= now()->year + 1; $y++)
                            <option value="{{ $y }}" {{ $year === $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </form>
        </div>
    </div>

    <div class="grid-2 reverse">
        <div class="card">
            <div class="card-header"><h2>Nuevo presupuesto — {{ $meses[$month] }} {{ $year }}</h2></div>
            <div class="card-body">
                @if ($categories->isEmpty())
                    <p class="text-muted">Primero crea categorías de gasto para asignarles un presupuesto.</p>
                @else
                    <form method="POST" action="{{ route('budgets.store') }}" class="form-grid">
                        @csrf
                        <input type="hidden" name="year" value="{{ $year }}">
                        <input type="hidden" name="month" value="{{ $month }}">
                        <div class="field">
                            <label for="category_id">Categoría de gasto</label>
                            <select id="category_id" name="category_id" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="amount">Límite mensual</label>
                            <input type="number" step="0.01" min="0.01" id="amount" name="amount" required placeholder="0.00">
                        </div>
                        <button type="submit" class="btn btn-primary btn-block">Guardar presupuesto</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h2>Presupuestos de {{ $meses[$month] }} {{ $year }}</h2></div>
            <div class="card-body">
                @if ($budgets->isEmpty())
                    <div class="empty">
                        <div class="emoji">🎯</div>
                        <p>No hay presupuestos para este mes.</p>
                    </div>
                @else
                    <div class="form-grid">
                        @foreach ($budgets as $budget)
                            @php $cls = $budget->percent >= 100 ? 'over' : ($budget->percent >= 80 ? 'warn' : ''); @endphp
                            <div>
                                <div class="flex justify-between items-center mb-3">
                                    <span class="cat-pill"><span class="dot" style="background: {{ $budget->category->color ?? '#64748b' }}"></span>{{ $budget->category->name ?? 'Categoría' }}</span>
                                    <form method="POST" action="{{ route('budgets.destroy', $budget) }}" onsubmit="return confirm('¿Eliminar este presupuesto?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Quitar</button>
                                    </form>
                                </div>
                                <div class="progress"><span class="{{ $cls }}" style="width: {{ $budget->percent }}%"></span></div>
                                <div class="flex justify-between mt-3" style="font-size: .85rem;">
                                    <span class="text-muted">Gastado: <strong class="amount expense">@money($budget->spent)</strong> de @money($budget->amount)</span>
                                    <span class="{{ $budget->remaining < 0 ? 'amount expense' : 'text-muted' }}">
                                        {{ $budget->remaining < 0 ? 'Excedido ' : 'Disponible ' }}@money(abs($budget->remaining))
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
