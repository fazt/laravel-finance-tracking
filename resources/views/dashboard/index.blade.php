@extends('layouts.app')
@section('title', 'Panel')
@section('subtitle', 'Resumen de ' . $currentMonthLabel)

@section('actions')
    <a href="{{ route('transactions.create') }}" class="btn btn-primary">+ Nuevo movimiento</a>
@endsection

@section('content')
    <div class="stat-grid">
        <div class="stat income">
            <div class="stat-icon">↑</div>
            <div class="label">Ingresos del mes</div>
            <div class="value income">@money($monthIncome)</div>
        </div>
        <div class="stat expense">
            <div class="stat-icon">↓</div>
            <div class="label">Gastos del mes</div>
            <div class="value expense">@money($monthExpense)</div>
        </div>
        <div class="stat balance">
            <div class="stat-icon">=</div>
            <div class="label">Balance del mes</div>
            <div class="value">@money($monthBalance)</div>
        </div>
        <div class="stat total">
            <div class="stat-icon">∑</div>
            <div class="label">Balance total</div>
            <div class="value">@money($totalBalance)</div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header"><h2>Ingresos vs Gastos (6 meses)</h2></div>
            <div class="card-body">
                <div class="chart-box"><canvas id="barChart"></canvas></div>
            </div>
        </div>
        <div class="card">
            <div class="card-header"><h2>Gastos por categoría</h2></div>
            <div class="card-body">
                @if ($expenseByCategory->isEmpty())
                    <div class="empty">
                        <div class="emoji">📭</div>
                        <p>Aún no hay gastos este mes.</p>
                    </div>
                @else
                    <div class="chart-box"><canvas id="doughnutChart"></canvas></div>
                @endif
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Movimientos recientes</h2>
            <a href="{{ route('transactions.index') }}" class="btn btn-outline btn-sm">Ver todos</a>
        </div>
        @if ($recentTransactions->isEmpty())
            <div class="empty">
                <div class="emoji">🧾</div>
                <p>No has registrado movimientos todavía.</p>
                <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm mt-3">Registrar el primero</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Descripción</th>
                            <th>Categoría</th>
                            <th class="text-right">Monto</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentTransactions as $t)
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
                                <td class="text-right amount {{ $t->type }}">
                                    {{ $t->type === 'income' ? '+' : '−' }}@money($t->amount)
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const months = @json($months);
    new Chart(document.getElementById('barChart'), {
        type: 'bar',
        data: {
            labels: months.map(m => m.label),
            datasets: [
                { label: 'Ingresos', data: months.map(m => m.income), backgroundColor: '#16a34a', borderRadius: 6 },
                { label: 'Gastos', data: months.map(m => m.expense), backgroundColor: '#dc2626', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: { y: { beginAtZero: true, ticks: { callback: v => '$' + v.toLocaleString() } } }
        }
    });

    @if ($expenseByCategory->isNotEmpty())
    const cats = @json($expenseByCategory);
    new Chart(document.getElementById('doughnutChart'), {
        type: 'doughnut',
        data: {
            labels: cats.map(c => c.label),
            datasets: [{ data: cats.map(c => c.total), backgroundColor: cats.map(c => c.color), borderWidth: 2, borderColor: '#fff' }]
        },
        options: {
            responsive: true, maintainAspectRatio: false, cutout: '62%',
            plugins: { legend: { position: 'bottom' } }
        }
    });
    @endif
</script>
@endpush
