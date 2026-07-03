<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Auth::user()->transactions()->with('category');

        if ($request->filled('type') && in_array($request->type, ['income', 'expense'])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('from')) {
            $query->whereDate('occurred_on', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('occurred_on', '<=', $request->to);
        }

        $transactions = $query->orderByDesc('occurred_on')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $categories = Auth::user()->categories()->orderBy('name')->get();

        $filteredIncome = (float) (clone $query)->where('type', 'income')->sum('amount');
        $filteredExpense = (float) (clone $query)->where('type', 'expense')->sum('amount');

        return view('transactions.index', compact(
            'transactions',
            'categories',
            'filteredIncome',
            'filteredExpense'
        ));
    }

    public function create()
    {
        return view('transactions.create', [
            'transaction' => new Transaction(['occurred_on' => now()->toDateString(), 'type' => 'expense']),
            'categories' => Auth::user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['user_id'] = Auth::id();

        Transaction::create($data);

        return redirect()->route('transactions.index')->with('status', 'Movimiento registrado.');
    }

    public function edit(Transaction $transaction)
    {
        $this->authorizeTransaction($transaction);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => Auth::user()->categories()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Transaction $transaction)
    {
        $this->authorizeTransaction($transaction);

        $transaction->update($this->validated($request));

        return redirect()->route('transactions.index')->with('status', 'Movimiento actualizado.');
    }

    public function destroy(Transaction $transaction)
    {
        $this->authorizeTransaction($transaction);

        $transaction->delete();

        return redirect()->route('transactions.index')->with('status', 'Movimiento eliminado.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', 'in:income,expense'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:255'],
            'occurred_on' => ['required', 'date'],
        ]);

        if (! empty($data['category_id'])) {
            $category = Category::find($data['category_id']);
            abort_if(! $category || $category->user_id !== Auth::id(), 403);
        }

        return $data;
    }

    private function authorizeTransaction(Transaction $transaction): void
    {
        abort_if($transaction->user_id !== Auth::id(), 403);
    }
}
