@extends('layouts.app')

@section('title', 'All Tasks')

@section('content')
<header class="page-heading"><div><p class="eyebrow">Complete schedule</p><h1>All tasks</h1><p class="lead">A clear view of everything behind you and ahead.</p></div><div class="summary-badge"><strong>{{ $tasks->count() }}</strong><span>Total tasks</span></div></header>

<section class="timeline">
@foreach ($tasks->groupBy(fn ($task) => $task->task_date->toDateString()) as $date => $dayTasks)
    @php($day = \Carbon\Carbon::parse($date))
    <div class="date-group">
        <div class="date-marker"><span>{{ $day->format('d') }}</span><small>{{ $day->format('M') }}</small></div>
        <div class="date-content">
            <div class="date-title"><h2>{{ $day->isToday() ? 'Today' : ($day->isTomorrow() ? 'Tomorrow' : $day->format('l')) }}</h2><span>{{ $day->format('F j, Y') }}</span></div>
            <div class="task-list compact">
            @foreach ($dayTasks as $task)
                <article class="task-row {{ $task->status === 'completed' ? 'completed' : '' }}"><span class="checkmark">{{ $task->status === 'completed' ? '✓' : '' }}</span><div class="task-copy"><h3>{{ $task->title }}</h3><p>{{ ucfirst($task->status) }}</p></div><span class="status {{ $task->status }}">{{ ucfirst($task->status) }}</span></article>
            @endforeach
            </div>
        </div>
    </div>
@endforeach
</section>
@endsection
