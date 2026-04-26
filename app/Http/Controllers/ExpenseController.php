<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Expense;

class ExpenseController extends Controller
{
    protected \App\Services\FirebaseService $firebase;

    public function __construct(\App\Services\FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    public function index()
    {
        $expenses = $this->firebase->getAllExpenses();
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'required|string',
        ]);

        $this->firebase->createExpense([
            'name' => $request->name,
            'amount' => (float)$request->amount,
            'category' => $request->category,
        ]);

        return redirect()->route('dashboard')->with('success', 'Expense added successfully');
    }

    public function edit($id)
    {
        $expense = $this->firebase->getExpense($id);
        if (!$expense) return redirect()->route('expenses.index')->with('error', 'Expense not found');
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'category' => 'required|string',
        ]);

        $this->firebase->updateExpense($id, [
            'name' => $request->name,
            'amount' => (float)$request->amount,
            'category' => $request->category,
        ]);

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully');
    }

    public function destroy($id)
    {
        $this->firebase->deleteExpense($id);
        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully');
    }
}
