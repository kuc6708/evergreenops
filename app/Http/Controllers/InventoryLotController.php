<?php
namespace App\Http\Controllers;

use App\Models\InventoryLot;
use App\Models\TreeSpecies;
use Illuminate\Http\Request;

class InventoryLotController extends Controller
{
    public function index(Request $request)
    {
        $farm = $request->get('current_farm');
        $query = $farm->inventoryLots()->with(['field', 'treeSpecies']);

        if ($request->field_id) $query->where('field_id', $request->field_id);
        if ($request->species_id) $query->where('tree_species_id', $request->species_id);
        if ($request->size_class) $query->where('size_class', $request->size_class);
        if ($request->grade) $query->where('grade', $request->grade);
        if ($request->low_inventory) $query->where('count_available', '<=', 10);

        $lots = $query->get();
        $fields = $farm->fields()->orderBy('name')->get();
        $species = TreeSpecies::where(function($q) use ($farm) {
            $q->where('farm_id', $farm->id)->orWhereNull('farm_id');
        })->orderBy('common_name')->get();
        $sizeClasses = InventoryLot::$sizeClasses;

        return view('inventory-lots.index', compact('farm', 'lots', 'fields', 'species', 'sizeClasses'));
    }

    public function create(Request $request)
    {
        $farm = $request->get('current_farm');
        $fields = $farm->fields()->orderBy('name')->get();
        $species = TreeSpecies::where(function($q) use ($farm) {
            $q->where('farm_id', $farm->id)->orWhereNull('farm_id');
        })->orderBy('common_name')->get();
        $sizeClasses = InventoryLot::$sizeClasses;
        return view('inventory-lots.create', compact('farm', 'fields', 'species', 'sizeClasses'));
    }

    public function store(Request $request)
    {
        $farm = $request->get('current_farm');
        $data = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'tree_species_id' => 'required|exists:tree_species,id',
            'size_class' => 'required|in:' . implode(',', array_keys(InventoryLot::$sizeClasses)),
            'grade' => 'required|in:premium,standard,economy,cull',
            'count_available' => 'required|integer|min:0',
            'estimated_price' => 'nullable|numeric|min:0',
            'planting_year' => 'nullable|integer|min:1900|max:2100',
            'notes' => 'nullable|string',
        ]);
        $data['farm_id'] = $farm->id;
        InventoryLot::create($data);
        return redirect()->route('inventory-lots.index')->with('success', 'Inventory lot created.');
    }

    public function show(InventoryLot $inventoryLot)
    {
        $inventoryLot->load(['field', 'treeSpecies', 'treeTags.customer']);
        return view('inventory-lots.show', ['lot' => $inventoryLot]);
    }

    public function edit(Request $request, InventoryLot $inventoryLot)
    {
        $farm = $request->get('current_farm');
        $fields = $farm->fields()->orderBy('name')->get();
        $species = TreeSpecies::where(function($q) use ($farm) {
            $q->where('farm_id', $farm->id)->orWhereNull('farm_id');
        })->orderBy('common_name')->get();
        $sizeClasses = InventoryLot::$sizeClasses;
        return view('inventory-lots.edit', compact('farm', 'inventoryLot', 'fields', 'species', 'sizeClasses'));
    }

    public function update(Request $request, InventoryLot $inventoryLot)
    {
        $data = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'tree_species_id' => 'required|exists:tree_species,id',
            'size_class' => 'required',
            'grade' => 'required|in:premium,standard,economy,cull',
            'count_available' => 'required|integer|min:0',
            'estimated_price' => 'nullable|numeric|min:0',
            'planting_year' => 'nullable|integer',
            'notes' => 'nullable|string',
        ]);
        $inventoryLot->update($data);
        return redirect()->route('inventory-lots.index')->with('success', 'Lot updated.');
    }

    public function destroy(InventoryLot $inventoryLot)
    {
        $inventoryLot->delete();
        return redirect()->route('inventory-lots.index')->with('success', 'Lot deleted.');
    }
}
