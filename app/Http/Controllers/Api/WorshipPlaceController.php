<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\WorshipPlace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class WorshipPlaceController extends Controller
{
    /**
     * Get all worship places
     */
    public function index(Request $request)
    {
        $query = WorshipPlace::where('is_active', true);

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'ILIKE', '%' . $request->search . '%')
                  ->orWhere('address', 'ILIKE', '%' . $request->search . '%');
            });
        }

        // Nearby search
        if ($request->has('latitude') && $request->has('longitude')) {
            $radius = $request->input('radius', 5); // default 5km
            $places = WorshipPlace::findNearby(
                $request->latitude,
                $request->longitude,
                $radius,
                100
            );
        } else {
            $places = $query->orderBy('created_at', 'desc')->get();
        }

        return response()->json([
            'success' => true,
            'data' => $places,
            'geojson' => WorshipPlace::getGeoJSONCollection($request->all())
        ]);
    }

    /**
     * Get single worship place
     */
    public function show($id)
    {
        $place = WorshipPlace::find($id);

        if (!$place) {
            return response()->json([
                'success' => false,
                'message' => 'Tempat ibadah tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $place,
            'geojson' => $place->geojson
        ]);
    }

    /**
     * Create new worship place
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'address' => 'required|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'description' => 'nullable|string',
            'contact' => 'nullable|string|max:255',
            'operational_hours' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('worship_places', 'public');
        }

        $data['created_by'] = auth()->id();
        $data['is_active'] = true;

        $place = WorshipPlace::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Tempat ibadah berhasil ditambahkan',
            'data' => $place
        ], 201);
    }

    /**
     * Update worship place
     */
    public function update(Request $request, $id)
    {
        $place = WorshipPlace::find($id);

        if (!$place) {
            return response()->json([
                'success' => false,
                'message' => 'Tempat ibadah tidak ditemukan'
            ], 404);
        }

        // Preprocess 'is_active' for multipart/form-data string booleans
        if ($request->has('is_active')) {
            $isActive = $request->input('is_active');
            if ($isActive === 'true' || $isActive === '1') {
                $request->merge(['is_active' => true]);
            } elseif ($isActive === 'false' || $isActive === '0') {
                $request->merge(['is_active' => false]);
            }
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string',
            'address' => 'sometimes|required|string',
            'latitude' => 'sometimes|required|numeric|between:-90,90',
            'longitude' => 'sometimes|required|numeric|between:-180,180',
            'description' => 'nullable|string',
            'contact' => 'nullable|string|max:255',
            'operational_hours' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active' => 'sometimes|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $validator->validated();

        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($place->photo) {
                Storage::disk('public')->delete($place->photo);
            }
            $data['photo'] = $request->file('photo')->store('worship_places', 'public');
        }

        $place->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Tempat ibadah berhasil diupdate',
            'data' => $place
        ], 200);
    }

    /**
     * Delete worship place
     */
    public function destroy($id)
    {
        $place = WorshipPlace::find($id);

        if (!$place) {
            return response()->json([
                'success' => false,
                'message' => 'Tempat ibadah tidak ditemukan'
            ], 404);
        }

        // Delete photo
        if ($place->photo) {
            Storage::disk('public')->delete($place->photo);
        }

        $place->delete();

        return response()->json([
            'success' => true,
            'message' => 'Tempat ibadah berhasil dihapus'
        ]);
    }

    /**
     * Get nearby places
     */
    public function nearby(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|numeric|min:0.1|max:50',
            'limit' => 'nullable|integer|min:1|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $places = WorshipPlace::findNearby(
            $request->latitude,
            $request->longitude,
            $request->input('radius', 5),
            $request->input('limit', 10)
        );

        return response()->json([
            'success' => true,
            'data' => $places
        ]);
    }

    /**
     * Get statistics
     */
    public function statistics()
    {
        $stats = WorshipPlace::getStatistics();
        $total = WorshipPlace::where('is_active', true)->count();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $total,
                'by_category' => $stats
            ]
        ]);
    }
}
