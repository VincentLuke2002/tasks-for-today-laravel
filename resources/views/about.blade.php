@extends('layouts.app')

@section('title', 'About')

@section('content')
<header class="page-heading about-heading"><div><p class="eyebrow">About Daymark</p><h1>Built to make every day feel manageable.</h1><p class="lead">Daymark is a Laravel task-management project that turns a real database into a focused daily view and a complete schedule.</p></div></header>

<section class="about-grid">
    <article class="about-main"><span class="section-label">The project</span><h2>Purposeful Laravel foundations</h2><p>The application uses migrations to define its data, a seeder to create a useful schedule, Eloquent models to retrieve records, and Blade views to present each page consistently.</p><div class="tech-row"><span>Laravel 13</span><span>Eloquent ORM</span><span>Blade</span><span>SQLite</span></div></article>
    <article class="developer-card"><div class="dev-mark">VL</div><span class="section-label">Developer</span><h2>Vincent Luke</h2><p>Web System Technologies student</p><a href="mailto:vincent.luke@example.com">vincent.luke@example.com</a></article>
</section>

<section class="principles"><article><strong>01</strong><div><h3>Today first</h3><p>The welcome page filters the database to show only tasks scheduled for today.</p></div></article><article><strong>02</strong><div><h3>One source of truth</h3><p>Every page reads through Eloquent models backed by the same relational data layer.</p></div></article><article><strong>03</strong><div><h3>Clear structure</h3><p>Routes, controllers, models, and views each have one understandable responsibility.</p></div></article></section>
@endsection
