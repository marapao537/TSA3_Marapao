@extends('layouts.app')

@section('title', 'Developer Profile')

@section('content')
    <h1>Developer Profile</h1>

    <p class="subtitle">
        Developer information stored in the users table.
    </p>

    <div class="card">
        @if ($user)
            <p><strong>Username:</strong> {{ $user->username }}</p>
            <p><strong>Full Name:</strong> {{ $user->full_name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
        @else
            <p>No user record found.</p>
        @endif
    </div>
@endsection