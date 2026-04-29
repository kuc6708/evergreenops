<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $farm = $request->get('current_farm');
        $query = $farm->tasks()->with(['field', 'assignedUser']);
        if ($request->status) $query->where('status', $request->status);
        if ($request->type) $query->where('type', $request->type);
        $tasks = $query->orderByRaw("FIELD(priority,'urgent','high','normal','low')")->orderBy('due_date')->get();
        $fields = $farm->fields()->orderBy('name')->get();
        return view('tasks.index', compact('farm', 'tasks', 'fields'));
    }

    public function create(Request $request)
    {
        $farm = $request->get('current_farm');
        $fields = $farm->fields()->orderBy('name')->get();
        $users = $farm->users()->get();
        return view('tasks.create', compact('farm', 'fields', 'users'));
    }

    public function store(Request $request)
    {
        $farm = $request->get('current_farm');
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:planting,shearing,mowing,spraying,tagging,harvest,repair,staffing,other',
            'field_id' => 'nullable|exists:fields,id',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,normal,high,urgent',
            'status' => 'required|in:open,in_progress,done,cancelled',
        ]);
        $data['farm_id'] = $farm->id;
        if ($data['status'] === 'done') $data['completed_at'] = Carbon::now();
        Task::create($data);
        return redirect()->route('tasks.index')->with('success', 'Task created.');
    }

    public function show(Request $request, Task $task)
    {
        return view('tasks.show', ['farm' => $request->get('current_farm'), 'task' => $task->load(['field', 'assignedUser'])]);
    }

    public function edit(Request $request, Task $task)
    {
        $farm = $request->get('current_farm');
        $fields = $farm->fields()->orderBy('name')->get();
        $users = $farm->users()->get();
        return view('tasks.edit', compact('farm', 'task', 'fields', 'users'));
    }

    public function update(Request $request, Task $task)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required',
            'field_id' => 'nullable|exists:fields,id',
            'assigned_to' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'priority' => 'required|in:low,normal,high,urgent',
            'status' => 'required|in:open,in_progress,done,cancelled',
        ]);
        if ($data['status'] === 'done' && !$task->completed_at) $data['completed_at'] = Carbon::now();
        $task->update($data);
        return redirect()->route('tasks.show', $task)->with('success', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }
}
