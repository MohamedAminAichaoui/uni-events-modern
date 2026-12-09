<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Http\Request;
<<<<<<< HEAD
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use RuntimeException;
=======
use Illuminate\Validation\Rule;
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2

class ClubController extends Controller
{
    public function index()
    {
        $clubs = Club::withCount(['events', 'members'])->orderBy('name')->get();

        return view('admin.clubs.index', compact('clubs'));
    }

    public function create()
    {
        return view('admin.clubs.create', ['club' => new Club]);
    }

    public function store(Request $request)
    {
<<<<<<< HEAD
        $data = $this->validated($request);
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('club-logos', 'public');
            if ($logoPath === false) {
                throw new RuntimeException('The club logo could not be stored.');
            }
            $data['logo_path'] = $logoPath;
        }

        Club::create($data);
=======
        Club::create($this->validated($request));
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2

        return redirect()->route('admin.clubs.index')->with('success', 'Club created.');
    }

    public function edit(Club $club)
    {
        return view('admin.clubs.edit', compact('club'));
    }

    public function update(Request $request, Club $club)
    {
<<<<<<< HEAD
        $data = $this->validated($request, $club);
        $oldLogoPath = $club->logo_path;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('club-logos', 'public');
            if ($logoPath === false) {
                throw new RuntimeException('The club logo could not be stored.');
            }
            $data['logo_path'] = $logoPath;
        }

        $club->update($data);
        if (isset($data['logo_path']) && $oldLogoPath && $oldLogoPath !== $data['logo_path']) {
            if (! Storage::disk('public')->delete($oldLogoPath)) {
                throw new RuntimeException('The previous club logo could not be deleted.');
            }
        }
=======
        $club->update($this->validated($request, $club));
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2

        return redirect()->route('admin.clubs.index')->with('success', 'Club updated.');
    }

    public function destroy(Club $club)
    {
<<<<<<< HEAD
        $logoPath = $club->logo_path;
        $club->delete(); // its events and memberships are deleted too (cascade)
        if ($logoPath && ! Storage::disk('public')->delete($logoPath)) {
            throw new RuntimeException('The club logo could not be deleted.');
        }
=======
        $club->delete(); // its events and memberships are deleted too (cascade)
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2

        return redirect()->route('admin.clubs.index')->with('success', 'Club deleted.');
    }

    private function validated(Request $request, ?Club $club = null): array
    {
<<<<<<< HEAD
        $data = $request->validate([
=======
        return $request->validate([
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
            'name' => ['required', 'string', 'max:255', Rule::unique('clubs', 'name')->ignore($club)],
            'acronym' => ['required', 'string', 'max:20'],
            'description' => ['required', 'string'],
            'email' => ['nullable', 'email', 'max:255'],
<<<<<<< HEAD
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        unset($data['logo']);

        return $data;
=======
        ]);
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
    }
}
