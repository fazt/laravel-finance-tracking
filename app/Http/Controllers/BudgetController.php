<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BudgetController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $year = (int) $request->input('year', Carbon::now()->year);
        $month = (int) $request->input('month', Carbon::now()->month);

        $start = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $budgets = $user->budgets()
            ->with('category')
            ->where('year', $year)
            ->where('month', $month)
            ->get()
            ->map(function (Budget $budget) use ($user, $start, $end) {
                $spent = (float) $user->transactions()
                    ->where('category_id', $budget->category_id)
                    ->whereBetween('occurred_on', [$start, $end])
                    ->sum('amount');

                $budget->spent = $spent;
                $budget->remaining = (float) $budget->amount - $spent;
                $budget->percent = $budget->amount > 0
                    ? min(100, round($spent / (float) $budget->amount * 100))
                    : 0;

                return $budget;
            });

        $categories = $user->categories()->expense()->orderBy('name')->get();

        return view('budgets.index', compact('budgets', 'categories', 'year', 'month'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
        ]);

        $category = Category::find($data['category_id']);
        abort_if(! $category || $category->user_id !== Auth::id(), 403);

        Auth::user()->budgets()->updateOrCreate(
            [
                'category_id' => $data['category_id'],
                'year' => $data['year'],
                'month' => $data['month'],
            ],
            ['amount' => $data['amount']]
        );

        return redirect()
            ->route('budgets.index', ['year' => $data['year'], 'month' => $data['month']])
            ->with('status', 'Presupuesto guardado.');
    }

    public function destroy(Budget $budget)
    {
        abort_if($budget->user_id !== Auth::id(), 403);

        $year = $budget->year;
        $month = $budget->month;
        $budget->delete();

        return redirect()
            ->route('budgets.index', ['year' => $year, 'month' => $month])
            ->with('status', 'Presupuesto eliminado.');
    }
}
