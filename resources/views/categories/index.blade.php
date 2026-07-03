@extends('layouts.app')
@section('title', 'Categorías')
@section('subtitle', 'Organiza tus ingresos y gastos')

@section('actions')
    <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Nueva categoría</a>
@endsection

@section('content')
    @php
        $groups = [
            'income' => ['title' => 'Ingresos', 'items' => $categories['income'] ?? collect()],
            'expense' => ['title' => 'Gastos', 'items' => $categories['expense'] ?? collect()],
        ];
    @endphp

    @foreach ($groups as $type => $group)
        <div class="section-title">{{ $group['title'] }}</div>
        <div class="card mb-3">
            @if ($group['items']->isEmpty())
                <div class="empty">
                    <div class="emoji">🏷️</div>
                    <p>No tienes categorías de {{ strtolower($group['title']) }}.</p>
                </div>
            @else
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Categoría</th>
                                <th>Movimientos</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($group['items'] as $category)
                                <tr>
                                    <td>
                                        <span class="cat-pill"><span class="dot" style="background: {{ $category->color }}"></span>{{ $category->name }}</span>
                                    </td>
                                    <td class="text-muted">{{ $category->transactions_count }} movimiento(s)</td>
                                    <td class="text-right">
                                        <div class="flex gap-2" style="justify-content: flex-end;">
                                            <a href="{{ route('categories.edit', $category) }}" class="btn btn-outline btn-sm">Editar</a>
                                            <form method="POST" action="{{ route('categories.destroy', $category) }}" onsubmit="return confirm('¿Eliminar esta categoría? Los movimientos asociados quedarán sin categoría.')">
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
            @endif
        </div>
    @endforeach
@endsection
