<?php
namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $farm = $request->get('current_farm');
        $expenses = $farm->expenses()->with('field')->orderByDesc('expense_date')->paginate(25);
        $fields = $farm->fields()->orderBy('name')->get();
        return view('expenses.index', compact('farm', 'expenses', 'fields'));
    }

    public function create(Request $request)
    {
        $farm = $request->get('current_farm');
        $fields = $farm->fields()->orderBy('name')->get();
        return view('expenses.create', compact('farm', 'fields'));
    }

    public function store(Request $request)
    {
        $farm = $request->get('current_farm');
        $data = $request->validate([
            'vendor' => 'nullable|string|max:255',
            'category' => 'required|in:labor,seedlings,equipment,fuel,supplies,marketing,insurance,taxes,repairs,other',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'field_id' => 'nullable|exists:fields,id',
            'notes' => 'nullable|string',
        ]);
        $data['farm_id'] = $farm->id;
        Expense::create($data);
        return redirect()->route('expenses.index')->with('success', 'Expense recorded.');
    }

    public function show(Request $request, Expense $expense)
    {
        return view('expenses.show', ['farm' => $request->get('current_farm'), 'expense' => $expense]);
    }

    public function edit(Request $request, Expense $expense)
    {
        $farm = $request->get('current_farm');
        $fields = $farm->fields()->orderBy('name')->get();
        return view('expenses.edit', compact('farm', 'expense', 'fields'));
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'vendor' => 'nullable|string|max:255',
            'category' => 'required',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'expense_date' => 'required|date',
            'field_id' => 'nullable|exists:fields,id',
            'notes' => 'nullable|string',
        ]);
        $expense->update($data);
        return redirect()->route('expenses.show', $expense)->with('success', 'Expense updated.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Expense deleted.');
    }
}
