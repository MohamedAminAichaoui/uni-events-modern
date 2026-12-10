<?php

namespace App\Http\Controllers\Manage;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckInController extends Controller
{
    /** Scanner page. A typed or scanned code goes straight to the ticket check. */
    public function index(Request $request)
    {
        if ($request->filled('code')) {
            $code = Str::upper(trim(basename($request->input('code'))));

            return redirect()->route('manage.checkin.show', $code);
        }

        return view('manage.checkin.index');
    }

    /** Shows who the ticket belongs to and lets the manager confirm. */
    public function show(string $code)
    {
        $registration = $this->findRegistration($code);

        if (! $registration) {
            return redirect()->route('manage.checkin.index')->with('error', 'Ticket not found.');
        }

        return view('manage.checkin.show', compact('registration'));
    }

    /** Marks the ticket as used. A ticket can only be used once. */
    public function store(string $code)
    {
        $registration = $this->findRegistration($code);

        if (! $registration) {
            return redirect()->route('manage.checkin.index')->with('error', 'Ticket not found.');
        }

        $updated = Registration::whereKey($registration->id)
            ->whereNull('checked_in_at')
            ->update(['checked_in_at' => now()]);

        if (! $updated) {
            return back()->with('error', 'This ticket was already used.');
        }

        return back()->with('success', 'Checked in. Welcome!');
    }

    private function findRegistration(string $code): ?Registration
    {
        $registration = Registration::with(['user', 'event.club'])
            ->where('ticket_code', $code)
            ->first();

        if ($registration) {
            // A club manager can only check in people for their own club's events.
            abort_unless(auth()->user()->canManage($registration->event), 403);
        }

        return $registration;
    }
}
