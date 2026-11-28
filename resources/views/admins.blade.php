@extends('layouts.app')
@section('title', 'Superadmin')
@section('content')
<header><h1>Admin Accounts</h1></header>
<form class="panel stack" method="post" action="{{ route('admins.store') }}">
    @csrf
    <h2>Create Admin</h2>
    <div class="form-grid">
        <label>Full Name<input name="name" value="{{ old('name') }}" required maxlength="255"></label>
        <label>Username<input name="username" value="{{ old('username') }}" required maxlength="255"></label>
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required maxlength="255"></label>
        <label>Default Password<input type="password" name="password" autocomplete="new-password" minlength="12" required></label>
    </div>
    <p>Choose at least 12 characters. Share the default password with the admin privately.</p>
    <div class="actions"><button class="button create-admin-button">Create Admin</button></div>
</form>
<div class="event-grid admin-accounts">
    @forelse($admins as $admin)
        <article class="panel stack">
            <header class="person">
                <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($admin->username ?? $admin->name, 0, 2)) }}</span>
                <div><h2>{{ $admin->username ?? $admin->name }}</h2><small>{{ $admin->email }}</small></div>
            </header>
            <div><span class="badge Active">Active</span></div>
            <p>Created {{ $admin->created_at?->format('M j, Y, g:i:s A') ?? '—' }}</p>
            @if($admin->default_password_hash)
                <form method="post" action="{{ route('admins.reset', $admin) }}" data-confirm="Reset the password for {{ $admin->username ?? $admin->name }} to its default?">
                    @csrf
                    @method('PUT')
                    <button class="button small outline" type="submit">Reset password to default</button>
                </form>
            @else
                <p>No default password</p>
            @endif
        </article>
    @empty
        <p class="panel">No admin accounts yet.</p>
    @endforelse
</div>
@include('components.pagination', ['rows' => $admins])
@endsection
