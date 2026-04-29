<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\InventoryLot;
use App\Models\TreeSpecies;
use App\Models\TreeTag;
use App\Services\TagService;
use Illuminate\Http\Request;

class TreeTagController extends Controller
{
    public function __construct(private TagService $tags) {}

    public function index(Request $request)
    {
        $farm = $request->get('current_farm');
        $query = $farm->treeTags()->with(['customer', 'field', 'treeSpecies']);

        if ($request->status) $query->where('status', $request->status);
        if ($request->field_id) $query->where('field_id', $request->field_id);
        if ($request->species_id) $query->where('tree_species_id', $request->species_id);
        if ($request->customer_id) $query->where('customer_id', $request->customer_id);
        if ($request->tag_number) $query->where('tag_number', 'like', '%' . $request->tag_number . '%');

        $tags = $query->orderBy('tag_number')->paginate(50);
        $fields = $farm->fields()->orderBy('name')->get();
        $species = TreeSpecies::where(function($q) use ($farm) {
            $q->where('farm_id', $farm->id)->orWhereNull('farm_id');
        })->get();

        return view('tree-tags.index', compact('farm', 'tags', 'fields', 'species'));
    }

    public function create(Request $request)
    {
        $farm = $request->get('current_farm');
        $fields = $farm->fields()->orderBy('name')->get();
        $species = TreeSpecies::where(function($q) use ($farm) {
            $q->where('farm_id', $farm->id)->orWhereNull('farm_id');
        })->get();
        $lots = $farm->inventoryLots()->with(['field', 'treeSpecies'])->get();
        return view('tree-tags.create', compact('farm', 'fields', 'species', 'lots'));
    }

    public function store(Request $request)
    {
        $farm = $request->get('current_farm');
        $data = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'tree_species_id' => 'required|exists:tree_species,id',
            'inventory_lot_id' => 'nullable|exists:inventory_lots,id',
            'tag_number' => 'required|string|max:50',
            'size_feet' => 'nullable|numeric',
            'price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);
        $data['farm_id'] = $farm->id;
        $data['status'] = 'available';
        TreeTag::create($data);
        return redirect()->route('tree-tags.index')->with('success', 'Tag created.');
    }

    public function show(Request $request, TreeTag $treeTag)
    {
        $treeTag->load(['field', 'treeSpecies', 'customer', 'inventoryLot']);
        return view('tree-tags.show', ['farm' => $request->get('current_farm'), 'tag' => $treeTag]);
    }

    public function edit(Request $request, TreeTag $treeTag)
    {
        $farm = $request->get('current_farm');
        $fields = $farm->fields()->orderBy('name')->get();
        $species = TreeSpecies::where(function($q) use ($farm) {
            $q->where('farm_id', $farm->id)->orWhereNull('farm_id');
        })->get();
        $customers = $farm->customers()->orderBy('last_name')->get();
        return view('tree-tags.edit', compact('farm', 'treeTag', 'fields', 'species', 'customers'));
    }

    public function update(Request $request, TreeTag $treeTag)
    {
        $data = $request->validate([
            'field_id' => 'required|exists:fields,id',
            'tree_species_id' => 'required|exists:tree_species,id',
            'tag_number' => 'required|string|max:50',
            'size_feet' => 'nullable|numeric',
            'price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
        ]);
        $treeTag->update($data);
        return redirect()->route('tree-tags.show', $treeTag)->with('success', 'Tag updated.');
    }

    public function destroy(TreeTag $treeTag)
    {
        $treeTag->delete();
        return redirect()->route('tree-tags.index')->with('success', 'Tag deleted.');
    }

    public function reserve(Request $request, TreeTag $treeTag)
    {
        $farm = $request->get('current_farm');
        $data = $request->validate(['customer_id' => 'required|exists:customers,id']);
        $customer = Customer::findOrFail($data['customer_id']);
        try {
            $this->tags->reserve($treeTag, $customer);
            return back()->with('success', "Tag #{$treeTag->tag_number} reserved for {$customer->full_name}.");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function sell(Request $request, TreeTag $treeTag)
    {
        try {
            $this->tags->sell($treeTag);
            return back()->with('success', "Tag #{$treeTag->tag_number} marked as sold.");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Request $request, TreeTag $treeTag)
    {
        try {
            $this->tags->cancel($treeTag);
            return back()->with('success', "Tag #{$treeTag->tag_number} cancelled.");
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
