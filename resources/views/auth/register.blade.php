@extends('layouts.app')
@section('title', 'Sign up')

@section('content')
<div class="max-w-md mx-auto card p-8">
    <h1 class="text-3xl font-extrabold text-navy">Create a student account</h1>
    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1" for="name">Full name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" class="w-full px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" class="w-full px-4 py-3">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="w-full px-4 py-3">
            <p class="mt-1 text-xs text-slate-500">At least 8 characters, with letters and numbers.</p>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1" for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="w-full px-4 py-3">
        </div>
        <button class="w-full rounded-xl bg-navy text-white font-semibold px-4 py-3 hover:bg-indigo-500 transition">Create account</button>
    </form>
    <p class="mt-6 text-sm text-slate-600">Already registered? <a href="{{ route('login') }}" class="text-navy font-semibold underline">Log in</a></p>
</div>
@endsection
