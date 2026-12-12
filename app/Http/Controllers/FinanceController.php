<?php

namespace App\Http\Controllers;

use App\Models\{Budget, Category, SavingGoal, Transaction};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FinanceController extends Controller
{
    public function categories(Request $request)
    {
        return view('categories.index', ['categories' => Category::whereNull('user_id')->orWhere('user_id', $request->user()->id)->orderBy('type')->orderBy('name')->get()]);
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100', 'type' => 'required|in:income,expense']);
        $data['name'] = trim(preg_replace('/\s+/', ' ', $data['name']));

        $exists = Category::where('type', $data['type'])
            ->whereRaw('LOWER(name) = ?', [mb_strtolower($data['name'])])
            ->where(fn ($query) => $query->whereNull('user_id')->orWhere('user_id', $request->user()->id))
            ->exists();

        if ($exists) {
            return back()
                ->withErrors(['name' => 'Kategori "'.$data['name'].'" sudah ada untuk tipe '.($data['type'] === 'income' ? 'pemasukan' : 'pengeluaran').'.'])
                ->withInput();
        }

        $request->user()->categories()->create($data);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function destroyCategory(Request $request, Category $category)
    {
        abort_unless($category->user_id === $request->user()->id, 403);
        $category->delete();
        return back()->with('success', 'Kategori dihapus.');
    }

    public function budgets(Request $request)
    {
        return view('budgets.index', ['budgets' => $request->user()->budgets()->with('category')->latest()->get()->each->withSpent(), 'categories' => $this->userCategories($request)]);
    }

    public function storeBudget(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100', 'amount' => 'required|numeric|min:0.01|max:'.Transaction::MAX_AMOUNT, 'period' => 'required|in:weekly,monthly,yearly', 'category_id' => ['nullable', Rule::exists('categories', 'id')->where(fn ($q) => $q->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $request->user()->id)))], 'start_date' => 'required|date', 'end_date' => 'nullable|date|after_or_equal:start_date']);
        $data['user_id'] = $request->user()->id;
        $request->user()->budgets()->create($data);
        return back()->with('success', 'Anggaran berhasil dibuat.');
    }

    public function goals(Request $request)
    {
        return view('goals.index', ['goals' => $request->user()->savingGoals()->latest()->get()]);
    }

    public function storeGoal(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:100', 'target_amount' => 'required|numeric|min:0.01|max:'.Transaction::MAX_AMOUNT, 'current_amount' => 'nullable|numeric|min:0|max:'.Transaction::MAX_AMOUNT, 'target_date' => 'nullable|date']);
        $data['current_amount'] = $data['current_amount'] ?? 0;
        $request->user()->savingGoals()->create($data + ['status' => 'active']);
        return back()->with('success', 'Target tabungan berhasil dibuat.');
    }

    public function analytics(Request $request)
    {
        $user = $request->user();
        $income = $user->transactions()->where('type', 'income')->sum('amount');
        $expense = $user->transactions()->where('type', 'expense')->sum('amount');
        $byCategory = $user->transactions()->where('type', 'expense')->with('category')->get()->groupBy(fn ($transaction) => $transaction->category?->name ?? 'Tanpa kategori')->map->sum('amount')->sortDesc();
        return view('analytics.index', compact('income', 'expense', 'byCategory'));
    }

    private function userCategories(Request $request)
    {
        return Category::whereNull('user_id')->orWhere('user_id', $request->user()->id)->orderBy('name')->get();
    }
}
