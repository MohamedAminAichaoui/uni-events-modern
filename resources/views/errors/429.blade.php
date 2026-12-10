@extends('layouts.app')
@section('title', 'Too many attempts')

@section('content')
<div class="max-w-md mx-auto card p-8 text-center">
    <p class="text-5xl">⏳</p>
    <h1 class="mt-4 text-2xl font-extrabold text-navy">Too many attempts</h1>
    <p class="mt-2 text-slate-600">For your security, sign-in is limited to 5 attempts per minute. Please wait a minute and try again.</p>
    <a href="{{ route('login') }}" class="mt-6 inline-block rounded-xl bg-navy px-5 py-3 font-semibold text-white hover:bg-indigo-500 transition">Back to log in</a>
</div>
@endsection
