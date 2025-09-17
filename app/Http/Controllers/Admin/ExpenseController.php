<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Expense;

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $expenses = Expense::latest()->paginate(10);
        return view('admin.expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('admin.expenses.create');
    }

public function store(Request $request)
{
    $request->validate([
        'description'  => 'required|string|max:255',
        'amount'       => 'required|numeric',
        'expense_date' => 'required|date',
    ]);

Expense::create([
        'description'  => $request->description,
        'amount'       => $request->amount,
        'expense_date' => $request->expense_date,
        'user_id'      => Auth::id(), // otomatis ambil id user yang login
    ]);
    return redirect()->route('admin.expenses.index')
        ->with('success', 'Pengeluaran berhasil ditambahkan.');
}

public function update(Request $request, Expense $expense)
{
    $request->validate([
        'description'  => 'required|string|max:255',
        'amount'       => 'required|numeric',
        'expense_date' => 'required|date',
    ]);

    $expense->update($request->only(['description', 'amount', 'expense_date']));

    return redirect()->route('admin.expenses.index')
        ->with('success', 'Pengeluaran diperbarui');
}

    public function edit(Expense $expense)
    {
        return view('admin.expenses.edit', compact('expense'));
    }

    // public function update(Request $request, Expense $expense)
    // {
    //             $request->validate([
    //         'description'  => 'required|string|max:255',
    //         'amount'       => 'required|numeric',
    //         'expense_date' => 'required|date',
    //     ]);


    //     $expense->update($request->all());
    //     return redirect()->route('admin.expenses.index')->with('success', 'Pengeluaran diperbarui');
    // }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('admin.expenses.index')->with('success', 'Pengeluaran dihapus');
    }
}
