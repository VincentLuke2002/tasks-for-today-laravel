<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Tasks for Today management system built with Laravel.">
    <title>@yield('title', 'Today') | Daymark</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('today') }}"><span class="brand-icon">✓</span><span>Daymark</span></a>
        <p class="nav-label">My workspace</p>
        <nav aria-label="Main navigation">
            <a class="{{ request()->routeIs('today') ? 'active' : '' }}" href="{{ route('today') }}"><span class="nav-icon">⌂</span><span>Today</span></a>
            <a class="{{ request()->routeIs('tasks.*') ? 'active' : '' }}" href="{{ route('tasks.index') }}"><span class="nav-icon">☷</span><span>All tasks</span></a>
            <a class="{{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}"><span class="nav-icon">○</span><span>Profile</span></a>
            <a class="{{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}"><span class="nav-icon">i</span><span>About</span></a>
        </nav>
        <div class="sidebar-quote"><span>“</span><p>Small steps still move you forward.</p></div>
        <div class="sidebar-foot"><span class="online-dot"></span><span>Workspace ready</span></div>
    </aside>

    <div class="main-area">
        <header class="mobile-header"><a class="brand dark" href="{{ route('today') }}"><span class="brand-icon">✓</span><span>Daymark</span></a><span>{{ now()->format('M j') }}</span></header>
        <main class="content">@yield('content')</main>
        <footer>Tasks for Today · Laravel 13</footer>
    </div>
</div>
</body>
</html>
