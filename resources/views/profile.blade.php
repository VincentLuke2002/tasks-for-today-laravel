@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<header class="page-heading"><div><p class="eyebrow">Personal workspace</p><h1>Your profile</h1><p class="lead">The account behind this task space.</p></div></header>

<section class="profile-layout">
    <article class="profile-card">
        <div class="profile-cover"></div>
        <div class="profile-body"><div class="profile-avatar">{{ strtoupper(substr($user->full_name, 0, 1)) }}</div><span class="availability"><i></i> Active account</span><h2>{{ $user->full_name }}</h2><p>{{ '@' . $user->username }}</p></div>
    </article>
    <article class="details-card">
        <div class="section-heading"><div><span class="section-label">Account</span><h2>Profile details</h2></div></div>
        <dl><div><dt>Full name</dt><dd>{{ $user->full_name }}</dd></div><div><dt>Username</dt><dd>{{ $user->username }}</dd></div><div><dt>Email address</dt><dd>{{ $user->email }}</dd></div><div><dt>Member since</dt><dd>{{ $user->created_at->format('F Y') }}</dd></div></dl>
    </article>
</section>
@endsection
