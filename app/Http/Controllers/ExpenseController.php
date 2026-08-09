<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth::user();

        // Otorisasi: Admin bisa melihat semua, User biasa hanya miliknya
        $query = $user->isAdmin() ? Expense::with(['user', 'category']) : $user->expenses()->with('category');

        // Filter Rentang Tanggal (EXP-04)
        if ($request->filled('start_date')) {
            $query->whereDate('expense_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('expense_date', '<=', $request->end_date);
        }

        // Filter Kategori (EXP-05)[cite: 2]
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $expenses = $query->latest('expense_date')->paginate(10)->withQueryString();

        // Total Nominal & Breakdown Kategori untuk Ringkasan (EXP-06 & EXP-07)[cite: 2]
        $totalAmount = $query->sum('amount');
        
        $categoryBreakdown = (clone $query)
            ->selectRaw('category_id, SUM(amount) as total')
            ->groupBy('category_id')
            ->with('category')
            ->get();

        $categories = Category::all();

        return view('expenses.index', compact('expenses', 'totalAmount', 'categoryBreakdown', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('expenses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validasi input: amount > 0, tanggal dan kategori wajib (EXP-08)[cite: 2]
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'expense_date' => 'required|date',
            'amount' => 'required|numeric|gt:0',
            'description' => 'nullable|string',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->expenses()->create($validated);

        return redirect()->route('expenses.index')->with('success', 'Catatan pengeluaran berhasil disimpan!');
    }

    public function edit(Expense $expense)
    {
        // Proteksi Otorisasi Ownership (AUTH-02)[cite: 2]
        $this->authorize('update', $expense);

        $categories = Category::all();
        return view('expenses.edit', compact('expense', 'categories'));
    }

    public function update(Request $request, Expense $expense)
    {
        $this->authorize('update', $expense);

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'expense_date' => 'required|date',
            'amount' => 'required|numeric|gt:0',
            'description' => 'nullable|string',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Pengeluaran berhasil diperbarui!');
    }

    public function destroy(Expense $expense)
    {
        $this->authorize('delete', $expense);
        $expense->delete();

        return back()->with('success', 'Pengeluaran berhasil dihapus!');
    }
}
