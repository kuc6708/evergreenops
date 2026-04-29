<?php
namespace App\Http\Controllers;

use App\Models\TreeSpecies;
use Illuminate\Http\Request;

class TreeSpeciesController extends Controller
{
    public function index(Request $request)
    {
        $farm = $request->get('current_farm');
        $species = TreeSpecies::where(function($q) use ($farm) {
            $q->where('farm_id', $farm->id)->orWhereNull('farm_id');
        })->orderBy('common_name')->get();
        return view('tree-species.index', compact('farm', 'species'));
    }

    public function create(Request $request)
    {
        return view('tree-species.create', ['farm' => $request->get('current_farm')]);
    }

    public function store(Request $request)
    {
        $farm = $request->get('current_farm');
        $data = $request->validate([
            'common_name' => 'required|string|max:255',
            'scientific_name' => 'nullable|string|max:255',
            'default_price' => 'nullable|numeric|min:0',
            'active' => 'boolean',
        ]);
        $data['farm_id'] = $farm->id;
        TreeSpecies::create($data);
        return redirect()->route('tree-species.index')->with('success', 'Species created.');
    }

    public function edit(Request $request, TreeSpecies $treeSpecy)
    {
        return view('tree-species.edit', ['farm' => $request->get('current_farm'), 'species' => $treeSpecy]);
    }

    public function update(Request $request, TreeSpecies $treeSpecy)
    {
        $data = $request->validate([
            'common_name' => 'required|string|max:255',
            'scientific_name' => 'nullable|string|max:255',
            'default_price' => 'nullable|numeric|min:0',
            'active' => 'boolean',
        ]);
        $treeSpecy->update($data);
        return redirect()->route('tree-species.index')->with('success', 'Species updated.');
    }

    public function destroy(TreeSpecies $treeSpecy)
    {
        $treeSpecy->delete();
        return redirect()->route('tree-species.index')->with('success', 'Species deleted.');
    }

    public function show(TreeSpecies $treeSpecy) { return redirect()->route('tree-species.index'); }
}
