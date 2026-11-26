@extends('layouts.app')

@section('title', 'Today')

@section('content')
<header class="page-heading">
    <div><p class="eyebrow">{{ now()->format('l, F j') }}</p><h1>Make today count.</h1><p class="lead">Focus on what matters, one task at a time.</p></div>
    <a class="text-link" href="{{ route('tasks.index') }}">View all tasks <span>→</span></a>
</header>

<section class="overview-grid">
    <article class="progress-card">
        <div class="progress-copy"><span class="section-label">Today's progress</span><strong>{{ $completedCount }} of {{ $tasks->count() }}</strong><p>tasks completed</p></div>
        <div class="progress-ring" style="--progress: {{ $progress * 3.6 }}deg"><div><strong>{{ $progress }}%</strong><span>done</span></div></div>
    </article>
    <article class="focus-card"><span class="focus-icon">✦</span><div><span class="section-label">Focus tip</span><strong>Start with one small win.</strong><p>Completing a simple task can build momentum for the rest of your day.</p></div></article>
</section>

<section class="task-section">
    <div class="section-heading"><div><span class="section-label">Your day</span><h2>Today's tasks</h2></div><span class="count-pill">{{ $tasks->count() }} tasks</span></div>
    <div class="task-list">
        @forelse ($tasks as $task)
        <article class="task-row {{ $task->status === 'completed' ? 'completed' : '' }}">
            <span class="checkmark">{{ $task->status === 'completed' ? '✓' : '' }}</span>
            <div class="task-copy"><h3>{{ $task->title }}</h3><p>{{ $task->status === 'completed' ? 'Completed today' : 'Ready when you are' }}</p></div>
            <span class="status {{ $task->status }}">{{ ucfirst($task->status) }}</span>
        </article>
        @empty
        <div class="empty-state"><span>☀</span><h3>Your day is clear</h3><p>No tasks are scheduled for today.</p></div>
        @endforelse
    </div>
</section>
@endsection
