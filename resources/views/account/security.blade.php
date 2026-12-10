@extends('layouts.app')
@section('title', 'Account security')

@section('content')
@php($status = session('status'))
<div class="max-w-2xl mx-auto">
    <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Your account</p>
    <h1 class="mt-1 text-3xl font-extrabold text-navy">Security</h1>
    <p class="mt-2 text-slate-500">Two-factor authentication asks for a code from your phone each time you log in, so a stolen password is not enough.</p>

    @if($status === 'two-factor-authentication-confirmed')
        <p class="mt-6 rounded-xl bg-emerald-50 px-4 py-3 font-semibold text-emerald-700">Two-factor authentication is now on.</p>
    @elseif($status === 'two-factor-authentication-disabled')
        <p class="mt-6 rounded-xl bg-amber-50 px-4 py-3 font-semibold text-amber-800">Two-factor authentication is off.</p>
    @elseif($status === 'recovery-codes-generated')
        <p class="mt-6 rounded-xl bg-emerald-50 px-4 py-3 font-semibold text-emerald-700">New recovery codes were generated. The old ones no longer work.</p>
    @endif

    <div class="card mt-6 p-6">
        @if(! $user->two_factor_secret)
            {{-- 1. Not enabled --}}
            <h2 class="text-xl font-bold text-navy">Two-factor authentication is off</h2>
            <p class="mt-2 text-sm text-slate-600">You need an authenticator app such as Google Authenticator, Microsoft Authenticator or Authy.</p>
            <form method="POST" action="{{ route('two-factor.enable') }}" class="mt-5">
                @csrf
                <button class="rounded-xl bg-navy px-5 py-3 font-semibold text-white transition hover:bg-indigo-500">Enable two-factor authentication</button>
            </form>

        @elseif(! $user->two_factor_confirmed_at)
            {{-- 2. Enabled, waiting for the first code --}}
            <h2 class="text-xl font-bold text-navy">Finish the setup</h2>
            <ol class="mt-3 list-decimal list-inside space-y-1 text-sm text-slate-600">
                <li>Open your authenticator app and scan this QR code.</li>
                <li>Type the 6-digit code the app shows, then press Confirm.</li>
            </ol>

            <div class="mt-5 inline-block rounded-2xl border border-slate-200 bg-white p-3">{!! $user->twoFactorQrCodeSvg() !!}</div>
            <p class="mt-3 text-xs text-slate-500">Cannot scan? Type this key in the app: <span class="font-mono font-bold">{{ decrypt($user->two_factor_secret) }}</span></p>

            <form method="POST" action="{{ route('two-factor.confirm') }}" class="mt-5 flex flex-wrap gap-3">
                @csrf
                <input type="text" name="code" inputmode="numeric" autocomplete="one-time-code" placeholder="123456" required class="px-4 py-3 tracking-widest">
                <button class="rounded-xl bg-gold-500 px-5 py-3 font-bold text-navy hover:bg-gold-400">Confirm</button>
            </form>
            @if($errors->confirmTwoFactorAuthentication->has('code'))
                <p class="mt-2 text-sm text-red-700">{{ $errors->confirmTwoFactorAuthentication->first('code') }}</p>
            @endif

            <form method="POST" action="{{ route('two-factor.disable') }}" class="mt-4">
                @csrf @method('DELETE')
                <button class="text-sm text-slate-500 underline">Cancel</button>
            </form>

        @else
            {{-- 3. Enabled and confirmed --}}
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-bold text-navy">Two-factor authentication is on</h2>
                <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold text-emerald-700">Protected</span>
            </div>

            <h3 class="mt-6 font-semibold">Recovery codes</h3>
            <p class="mt-1 text-sm text-slate-600">Keep these somewhere safe. Each code works once if you lose your phone.</p>
            <div class="mt-3 grid grid-cols-2 gap-2 rounded-2xl bg-slate-100 p-4 font-mono text-sm">
                @foreach(json_decode(decrypt($user->two_factor_recovery_codes), true) as $code)
                    <span>{{ $code }}</span>
                @endforeach
            </div>

            <div class="mt-5 flex flex-wrap gap-3">
                <form method="POST" action="{{ route('two-factor.regenerate-recovery-codes') }}">
                    @csrf
                    <button class="rounded-xl border border-navy px-4 py-2.5 text-sm font-semibold text-navy hover:bg-slate-50">Generate new codes</button>
                </form>
                <form method="POST" action="{{ route('two-factor.disable') }}">
                    @csrf @method('DELETE')
                    <button class="rounded-xl border border-red-700 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-50">Disable</button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
