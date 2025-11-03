<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTaskRequest;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Lấy query từ URL (?search=...&status=...&sort=...)
        $filters = [
            'search' => $request->query('search'),
            'status' => $request->query('status'),
            'sort'   => $request->query('sort'),
        ];

        // Truy vấn task có điều kiện linh hoạt
        $tasks = Task::when($request->has('status') && $request->status !== '', function ($query) use ($request) {
            $query->where('status', $request->status);
        })
            ->when($request->search, function ($query, $search) {
                $query->where('description', 'like', "%{$search}%");
            })
            ->when($request->sort, function ($query, $sort) {
                switch ($sort) {
                    case 'due_date_asc':
                        $query->orderBy('due_date', 'ASC');
                        break;
                    case 'due_date_desc':
                        $query->orderBy('due_date', 'DESC');
                        break;
                    case 'created_at_asc':
                        $query->orderBy('created_at', 'ASC');
                        break;
                    case 'created_at_desc':
                        $query->orderBy('created_at', 'DESC');
                        break;
                    default:
                        $query->orderBy('id', 'DESC');
                        break;
                }
            }, function ($query) {
                $query->orderBy('id', 'desc');
            })
            ->paginate(10)
            ->withQueryString();


        // Trả về view cùng dữ liệu và bộ lọc hiện tại
        return view('tasks.index', [
            'tasks' => $tasks,
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tasks = Task::all();
        return view('tasks.create', compact('tasks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $data = array_merge($request->all(), [
            'user_id' => Auth::id()
        ]);

        Task::create($data);

        return redirect()->route('tasks.index')
            ->with('success', 'Create new task successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $tasks = Task::findOrFail($id);
        return view('tasks.show', compact('tasks'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tasks = Task::findOrFail($id);
        return view('tasks.edit', compact('tasks'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreTaskRequest $request, $id)
    {
        $tasks = Task::findOrFail($id);

        $tasks->update($request->all());

        return redirect()->route('tasks.index')
            ->with('success', 'update task successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $tasks = Task::findOrFail($id);

        $tasks->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'delete task successfully');
    }
}
