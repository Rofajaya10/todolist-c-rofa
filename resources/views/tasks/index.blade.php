@extends('layouts.app')

@section('content')
    <h1 class="mb-4">My To-Do List</h1>

    <a href="{{ route('tasks.create') }}" class="btn btn-success mb-3">+ Add New Task</a>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Tampilkan task dengan deadline dalam 3 hari dan belum selesai --}}
    @if ($upcomingTasks->count())
        <h4 class="mt-4">⏰ Task Mendekati Deadline (≤ 3 hari)</h4>
        <ul class="list-group mb-4">
            @foreach ($upcomingTasks as $task)
                <li class="list-group-item d-flex justify-content-between align-items-center bg-warning-subtle">
                    <div>
                        <strong>{{ $task->title }}</strong> 
                        (Deadline: <em>{{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}</em>)<br>
                        <small>{{ $task->description }}</small>
                    </div>
                    <div>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('tasks.edit', $task->id) }}">Edit</a>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

    {{-- Tampilkan semua task dikelompokkan berdasarkan status --}}
    @forelse ($groupedTasks as $status => $tasks)
        <h4 class="mt-4">📌 Status: {{ $status }}</h4>
        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Deadline</th>
                    <th>Description</th>
                    <th>Completed</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tasks as $task)
                    <tr @if(!$task->is_completed) class="table-warning" @endif>
                        <td>{{ $task->title }}</td>
                        <td>{{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}</td>
                        <td>{{ $task->description }}</td>
                        <td>
                            @if($task->is_completed)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-danger">No</span>
                            @endif
                        </td>
                        <td>
                            <a class="btn btn-sm btn-warning" href="{{ route('tasks.edit', $task->id) }}">Edit</a>
                            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @empty
        <p class="text-muted">Tidak ada task untuk ditampilkan.</p>
    @endforelse
@endsection
