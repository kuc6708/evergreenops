<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $farm = $request->get('current_farm');
        $search = $request->search;
        $customers = $farm->customers()
            ->when($search, fn($q) => $q->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%$search%")
                  ->orWhere('last_name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('phone', 'like', "%$search%");
            }))
            ->orderBy('last_name')->orderBy('first_name')
            ->paginate(25);
        return view('customers.index', compact('farm', 'customers', 'search'));
    }

    public function create(Request $request)
    {
        return view('customers.create', ['farm' => $request->get('current_farm')]);
    }

    public function store(Request $request)
    {
        $farm = $request->get('current_farm');
        $data = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:2',
            'zip' => 'nullable|string|max:10',
            'marketing_opt_in' => 'boolean',
            'notes' => 'nullable|string',
        ]);
        $data['farm_id'] = $farm->id;
        $customer = Customer::create($data);
        return redirect()->route('customers.show', $customer)->with('success', 'Customer created.');
    }

    public function show(Request $request, Customer $customer)
    {
        $customer->load(['treeTags.field', 'treeTags.treeSpecies', 'sales.items']);
        return view('customers.show', ['farm' => $request->get('current_farm'), 'customer' => $customer]);
    }

    public function edit(Request $request, Customer $customer)
    {
        return view('customers.edit', ['farm' => $request->get('current_farm'), 'customer' => $customer]);
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:2',
            'zip' => 'nullable|string|max:10',
            'marketing_opt_in' => 'boolean',
            'notes' => 'nullable|string',
        ]);
        $customer->update($data);
        return redirect()->route('customers.show', $customer)->with('success', 'Customer updated.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted.');
    }
}
