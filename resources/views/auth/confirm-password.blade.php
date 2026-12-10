@extends('layouts.app')
@section('title', 'Confirm password')

@section('content')
<div class="max-w-md mx-auto card p-8">
    <h1 class="text-3xl font-extrabold text-navy">Confirm your password</h1>
    <p class="mt-1 text-sm text-slate-500">This is a secure area. Please confirm your password to continue.</p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1" for="password">Password</label>
            <input id="password" type="password" name="password" required autofocus autocomplete="current-password" class="w-full px-4 py-3">
        </div>
        <button class="w-full rounded-xl bg-navy text-white font-semibold px-4 py-3 hover:bg-indigo-500 transition">Confirm</button>
    </form>
</div>
@endsection
