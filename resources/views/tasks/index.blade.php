@extends('layouts.app')

@section('title', 'Complete Task List')

@section('content')
    <h1>Complete Task List</h1>

    <p class="subtitle">
        Every task in the database, ordered by date.
    </p>

    <table>
        <thead>
            <tr>
                <th>Task</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>

                    <td>
                        <span class="badge {{ $task->status }}">
                            {{ ucfirst($task->status) }}
                        </span>
                    </td>

                    <td>
                        {{ $task->task_date->format('F j, Y') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">No tasks found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection