@extends('layouts.app')
@section('title', 'Scan tickets')

@section('content')
<div class="max-w-xl mx-auto">
    <p class="text-sm font-semibold uppercase tracking-wider text-indigo-600">Door check-in</p>
    <h1 class="mt-1 text-3xl font-extrabold text-navy">Scan a ticket</h1>
    <p class="mt-2 text-slate-500">Scan the student's QR code with the camera, or type the ticket code.</p>

    <div class="card mt-6 p-6">
        <div id="reader" class="min-h-[8rem] overflow-hidden rounded-2xl bg-slate-100"></div>
        <button id="startScan" type="button" class="mt-4 w-full rounded-xl bg-navy px-4 py-3 font-semibold text-white transition hover:bg-indigo-500">Start camera</button>
        <p id="scanMsg" class="mt-3 text-sm text-red-700"></p>
    </div>

    <form method="GET" action="{{ route('manage.checkin.index') }}" class="card mt-6 p-6">
        <label for="code" class="mb-2 block text-sm font-medium">Or type the ticket code</label>
        <div class="flex gap-3">
            <input id="code" name="code" type="text" required autocomplete="off" placeholder="ABCD1234EFGH" class="w-full px-4 py-3 font-mono uppercase">
            <button class="rounded-xl bg-gold-500 px-5 py-3 font-bold text-navy hover:bg-gold-400">Check</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script>
    const startButton = document.getElementById('startScan');
    const message = document.getElementById('scanMsg');
    const checkInBase = @json(url('manage/check-in'));

    startButton.addEventListener('click', async () => {
        const scanner = new Html5Qrcode('reader');
        try {
            await scanner.start({ facingMode: 'environment' }, { fps: 10, qrbox: 240 }, (text) => {
                scanner.stop().catch(() => {});
                // The QR holds a link ending with the code, so keep only the last part.
                const code = text.trim().split('/').pop();
                window.location.href = checkInBase + '/' + encodeURIComponent(code);
            });
            startButton.classList.add('hidden');
        } catch (error) {
            message.textContent = 'Camera not available. Allow camera access, or type the code below.';
        }
    });
</script>
@endpush
