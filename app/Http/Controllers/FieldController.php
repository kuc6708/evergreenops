<?php
namespace App\Http\Controllers;

use App\Models\Field;
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function index(Request $request)
    {
        $farm = $request->get('current_farm');
        $fields = $farm->fields()->with(['inventoryLots'])->get();
        return view('fields.index', compact('farm', 'fields'));
    }

    public function create(Request $request)
    {
        $farm = $request->get('current_farm');
        return view('fields.create', compact('farm'));
    }

    public function store(Request $request)
    {
        $farm = $request->get('current_farm');
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'acres' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,resting,harvested,inactive',
            'notes' => 'nullable|string',
        ]);
        $farm->fields()->create($data);
        return redirect()->route('fields.index')->with('success', 'Field created.');
    }

    public function show(Request $request, Field $field)
    {
        $farm = $request->get('current_farm');
        $field->load(['inventoryLots.treeSpecies', 'treeTags.customer', 'treeTags.treeSpecies', 'tasks']);
        return view('fields.show', compact('farm', 'field'));
    }

    public function edit(Request $request, Field $field)
    {
        $farm = $request->get('current_farm');
        return view('fields.edit', compact('farm', 'field'));
    }

    public function update(Request $request, Field $field)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'acres' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,resting,harvested,inactive',
            'notes' => 'nullable|string',
        ]);
        $field->update($data);
        return redirect()->route('fields.show', $field)->with('success', 'Field updated.');
    }

    public function destroy(Field $field)
    {
        $field->delete();
        return redirect()->route('fields.index')->with('success', 'Field deleted.');
    }
}
