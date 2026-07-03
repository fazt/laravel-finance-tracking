@extends('layouts.app')
@section('title', 'Movimientos')
@section('subtitle', 'Todos tus ingresos y gastos')

@section('actions')
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Nuevo movimiento</a>
@endsection

@section('content')
    <div class="stat-grid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
        <div class="stat income">
            <div class="label">Ingresos (filtro)</div>
            <div class="value income">@money($filteredIncome)</div>
        </div>
        <div class="stat expense">
            <div class="label">Gastos (filtro)</div>
            <div class="value expense">@money($filteredExpense)</div>
        </div>
        <div class="stat balance">
            <div class="label">Balance (filtro)</div>
            <div class="value">@money($filteredIncome - $filteredExpense)</div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('transactions.index') }}" class="filter-bar">
                <div class="field">
                    <label>Tipo</label>
                    <select name="type">
                        <option value="">Todos</option>
                        <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Ingresos</option>
                        <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Gastos</option>
                    </select>
                </div>
                <div class="field">
                    <label>Categoría</label>
                    <select name="category_id">
                        <option value="">Todas</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label>Desde</label>
                    <input type="date" name="from" value="{{ request('from') }}">
                </div>
                <div class="field">
                    <label>Hasta</label>
                    <input type="date" name="to" value="{{ request('to') }}">
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="btn btn-primary">Filtrar</button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-outline">Limpiar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        @if ($transactions->isEmpty())
            <div class="empty">
                <div class="emoji">🔍</div>
                <p>No se encontraron movimientos con los filtros seleccionados.</p>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Descripción</th>
                            <th>Categoría</th>
                            <th>Tipo</th>
                            <th class="text-right">Monto</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $t)
                            <tr>
                                <td>{{ $t->occurred_on->format('d/m/Y') }}</td>
                                <td>{{ $t->description ?: '—' }}</td>
                                <td>
                                    @if ($t->category)
                                        <span class="cat-pill"><span class="dot" style="background: {{ $t->category->color }}"></span>{{ $t->category->name }}</span>
                                    @else
                                        <span class="text-muted">Sin categoría</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $t->type }}">{{ $t->type === 'income' ? 'Ingreso' : 'Gasto' }}</span>
                                </td>
                                <td class="text-right amount {{ $t->type }}">
                                    {{ $t->type === 'income' ? '+' : '−' }}@money($t->amount)
                                </td>
                                <td class="text-right">
                                    <div class="flex gap-2" style="justify-content: flex-end;">
                                        <a href="{{ route('transactions.edit', $t) }}" class="btn btn-outline btn-sm">Editar</a>
                                        <form method="POST" action="{{ route('transactions.destroy', $t) }}" onsubmit="return confirm('¿Eliminar este movimiento?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div style="padding: 0 22px 18px;">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>
@endsection
