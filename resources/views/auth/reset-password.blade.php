@extends('layouts.app')
@section('title', 'Reset password')

@section('content')
<div class="max-w-md mx-auto card p-8">
    <h1 class="text-3xl font-extrabold text-navy">Choose a new password</h1>

    <form method="POST" action="{{ route('password.update') }}" class="mt-6 space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div>
            <label class="block text-sm font-medium mb-1" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autocomplete="username" class="w-full px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" for="password">New password</label>
            <input id="password" type="password" name="password" required autofocus autocomplete="new-password" class="w-full px-4 py-3">
            <p class="mt-1 text-xs text-slate-500">At least 8 characters, with letters and numbers.</p>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" for="password_confirmation">Confirm new password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full px-4 py-3">
        </div>
        <button class="w-full rounded-xl bg-navy text-white font-semibold px-4 py-3 hover:bg-indigo-500 transition">Reset password</button>
    </form>
</div>
@endsection
