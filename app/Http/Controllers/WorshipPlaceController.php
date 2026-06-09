<?php

namespace App\Http\Controllers;

use App\Models\WorshipPlace;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WorshipPlaceController extends Controller
{
    public function index()
    {
        $places = WorshipPlace::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('worship_places.index', compact('places'));
    }

    public function create()
    {
        $categories = ['Masjid', 'Gereja', 'Vihara', 'Pura', 'Klenteng'];
        
        return view('worship_places.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'address' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'description' => 'nullable|string',
            'contact' => 'nullable|string|max:255',
            'operational_hours' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('worship_places', 'public');
        }

        $validated['created_by'] = auth()->id();
        $validated['is_active'] = $request->has('is_active');

        $place = WorshipPlace::create($validated);

        ActivityLog::log(
            'create',
            $place,
            $place->id,
            'Menambahkan tempat ibadah: ' . $place->name,
            null,
            $validated
        );

        return redirect()->route('worship_places.index')
            ->with('success', 'Tempat ibadah berhasil ditambahkan.');
    }

    public function edit(WorshipPlace $worshipPlace)
    {
        $categories = ['Masjid', 'Gereja', 'Vihara', 'Pura', 'Klenteng'];
        
        return view('worship_places.edit', compact('worshipPlace', 'categories'));
    }

    public function update(Request $request, WorshipPlace $worshipPlace)
    {
        $oldValues = $worshipPlace->toArray();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'address' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'description' => 'nullable|string',
            'contact' => 'nullable|string|max:255',
            'operational_hours' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active' => 'boolean',
        ]);

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($worshipPlace->photo) {
                Storage::disk('public')->delete($worshipPlace->photo);
            }
            $validated['photo'] = $request->file('photo')->store('worship_places', 'public');
        }

        $validated['is_active'] = $request->has('is_active');

        $worshipPlace->update($validated);

        ActivityLog::log(
            'update',
            $worshipPlace,
            $worshipPlace->id,
            'Mengupdate tempat ibadah: ' . $worshipPlace->name,
            $oldValues,
            $validated
        );

        return redirect()->route('worship_places.index')
            ->with('success', 'Tempat ibadah berhasil diupdate.');
    }

    public function destroy(WorshipPlace $worshipPlace)
    {
        $oldValues = $worshipPlace->toArray();
        $name = $worshipPlace->name;

        // Delete photo
        if ($worshipPlace->photo) {
            Storage::disk('public')->delete($worshipPlace->photo);
        }

        $worshipPlace->delete();

        ActivityLog::log(
            'delete',
            WorshipPlace::class,
            null,
            'Menghapus tempat ibadah: ' . $name,
            $oldValues,
            null
        );

        return redirect()->route('worship_places.index')
            ->with('success', 'Tempat ibadah berhasil dihapus.');
    }

    public function export()
    {
        $places = WorshipPlace::where('is_active', true)->get();

        return response()->json([
            'data' => $places,
            'geojson' => WorshipPlace::getGeoJSONCollection()
        ]);
    }
}
