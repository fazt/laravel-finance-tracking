<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth = Carbon::now()->endOfMonth();

        $monthIncome = (float) $user->transactions()
            ->income()
            ->whereBetween('occurred_on', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $monthExpense = (float) $user->transactions()
            ->expense()
            ->whereBetween('occurred_on', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $totalIncome = (float) $user->transactions()->income()->sum('amount');
        $totalExpense = (float) $user->transactions()->expense()->sum('amount');
        $totalBalance = $totalIncome - $totalExpense;

        $recentTransactions = $user->transactions()
            ->with('category')
            ->orderByDesc('occurred_on')
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        // Gastos del mes agrupados por categoría (para gráfico de dona)
        $expenseByCategory = $user->transactions()
            ->expense()
            ->whereBetween('occurred_on', [$startOfMonth, $endOfMonth])
            ->select('category_id', DB::raw('SUM(amount) as total'))
            ->groupBy('category_id')
            ->with('category')
            ->get()
            ->map(function ($row) {
                return [
                    'label' => $row->category->name ?? 'Sin categoría',
                    'color' => $row->category->color ?? '#64748b',
                    'total' => (float) $row->total,
                ];
            });

        // Ingresos vs gastos de los últimos 6 meses (para gráfico de barras)
        $months = collect();
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $income = (float) $user->transactions()
                ->income()
                ->whereBetween('occurred_on', [$start, $end])
                ->sum('amount');

            $expense = (float) $user->transactions()
                ->expense()
                ->whereBetween('occurred_on', [$start, $end])
                ->sum('amount');

            $months->push([
                'label' => $this->monthLabel($month),
                'income' => $income,
                'expense' => $expense,
            ]);
        }

        return view('dashboard.index', [
            'monthIncome' => $monthIncome,
            'monthExpense' => $monthExpense,
            'monthBalance' => $monthIncome - $monthExpense,
            'totalBalance' => $totalBalance,
            'recentTransactions' => $recentTransactions,
            'expenseByCategory' => $expenseByCategory,
            'months' => $months,
            'currentMonthLabel' => $this->monthLabel(Carbon::now()),
        ]);
    }

    private function monthLabel(Carbon $date): string
    {
        $meses = [
            1 => 'Ene', 2 => 'Feb', 3 => 'Mar', 4 => 'Abr', 5 => 'May', 6 => 'Jun',
            7 => 'Jul', 8 => 'Ago', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dic',
        ];

        return $meses[$date->month] . ' ' . $date->year;
    }
}
