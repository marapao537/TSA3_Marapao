@extends('layouts.app')

@section('title', 'Today’s Tasks')

@section('content')
    <div class="page-heading">
        <div>
            <div class="eyebrow">Daily overview</div>
            <h1>Today’s tasks</h1>
            <p class="subtitle">
                A focused list of the work scheduled for today.
            </p>
        </div>

        <div class="date-label">
            {{ now()->format('l, F j, Y') }}
        </div>
    </div>

    <section class="content-panel">
        <div class="panel-heading">
            <h2>Scheduled work</h2>
            <p>{{ $tasks->count() }} task(s)</p>
        </div>

        @forelse ($tasks as $task)
            <div class="task">
                <div>
                    <div class="task-title">{{ $task->title }}</div>
                    <div class="task-date">
                        {{ $task->task_date->format('F j, Y') }}
                    </div>
                </div>

                <span class="badge {{ $task->status }}">
                    {{ ucfirst($task->status) }}
                </span>
            </div>
        @empty
            <div class="task">
                <div>
                    <div class="task-title">No tasks scheduled</div>
                    <div class="task-date">
                        Your task list is clear for today.
                    </div>
                </div>
            </div>
        @endforelse
    </section>
@endsection