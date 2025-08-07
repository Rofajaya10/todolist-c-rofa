<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $threeDaysFromNow = Carbon::today()->addDays(3);

        // Ambil task yang belum selesai dan deadline dalam 3 hari ke depan
        $upcomingTasks = Task::where('is_completed', false)
            ->whereBetween('deadline', [$today, $threeDaysFromNow])
            ->orderBy('deadline', 'asc')
            ->get();

        // Group berdasarkan status
        $groupedTasks = Task::all()->groupBy('status');

        return view('tasks.index', compact('upcomingTasks', 'groupedTasks'));
    }

    public function create()
    {
        $users = User::all();
        return view('tasks.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'deadline' => 'required|date',
            'status' => 'required'
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'status' => $request->status,
            'is_completed' => $request->has('is_completed')
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas Berhasil Ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $task = Task::find($id);
        return view('tasks.edit', compact('task'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'deadline' => 'required|date',
            'status' => 'required'
        ]);

        $task = Task::find($id);
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'status' => $request->status,
            'is_completed' => $request->has('is_completed')
        ]);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas Berhasil Di Update');
    }

    public function destroy(string $id)
    {
        $task = Task::find($id);
        $task->delete();
        return redirect()->route('tasks.index')
            ->with('success', 'Tugas Berhasil Di Delete');
    }
}
