<?php
namespace App\Http\Controllers;

use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FarmController extends Controller
{
    public function index(Request $request)
    {
        $farms = $request->user()->farms;
        return view('farms.index', compact('farms'));
    }

    public function create()
    {
        return view('farms.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:2',
            'zip' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'timezone' => 'nullable|string',
            'sales_tax_rate' => 'nullable|numeric|min:0|max:100',
        ]);
        $data['slug'] = Str::slug($data['name'] . '-' . Str::random(4));
        $farm = Farm::create($data);
        $farm->users()->attach($request->user()->id, ['role' => 'owner']);
        session(['current_farm_id' => $farm->id]);
        return redirect()->route('dashboard')->with('success', 'Farm created! Welcome to EvergreenOps.');
    }

    public function show(Farm $farm)
    {
        return view('farms.show', compact('farm'));
    }

    public function edit(Farm $farm)
    {
        return view('farms.edit', compact('farm'));
    }

    public function update(Request $request, Farm $farm)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:2',
            'zip' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'timezone' => 'nullable|string',
            'sales_tax_rate' => 'nullable|numeric|min:0|max:100',
            'default_reduce_inventory_on_reservation' => 'boolean',
            'season_start_date' => 'nullable|date',
            'season_end_date' => 'nullable|date',
        ]);
        $farm->update($data);
        return redirect()->route('farms.show', $farm)->with('success', 'Farm settings updated.');
    }

    public function destroy(Farm $farm)
    {
        $farm->delete();
        return redirect()->route('farms.index')->with('success', 'Farm deleted.');
    }
}
