@extends('layouts.app')
@section('title', 'Log in')

@section('content')
<div class="max-w-md mx-auto card p-8">
    <h1 class="text-3xl font-extrabold text-navy">Log in</h1>
    <p class="mt-1 text-sm text-slate-500">After 5 failed attempts you must wait one minute.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full px-4 py-3">
        </div>
        <div class="flex items-center justify-between gap-3 text-sm">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="remember"> Keep me logged in
            </label>
            <a href="{{ route('password.request') }}" class="text-navy font-semibold underline">Forgot your password?</a>
        </div>
        <button class="w-full rounded-xl bg-navy text-white font-semibold px-4 py-3 hover:bg-indigo-500 transition">Log in</button>
    </form>
    <p class="mt-6 text-sm text-slate-600">No account yet? <a href="{{ route('register') }}" class="text-navy font-semibold underline">Create a student account</a></p>
</div>
@endsection
