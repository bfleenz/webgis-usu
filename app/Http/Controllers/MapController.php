<?php

namespace App\Http\Controllers;

use App\Models\WorshipPlace;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index()
    {
        $categories = WorshipPlace::select('category')
            ->distinct()
            ->pluck('category');

        // Koordinat USU untuk center map
        $usuCenter = [
            'latitude' => 3.5687,
            'longitude' => 98.6572
        ];

        return view('map.index', compact('categories', 'usuCenter'));
    }

    public function getGeoJSON(Request $request)
    {
        $filters = [
            'category' => $request->input('category'),
            'search' => $request->input('search'),
        ];

        $geojson = WorshipPlace::getGeoJSONCollection($filters);

        return response()->json($geojson);
    }

    public function show($id)
    {
        $place = WorshipPlace::findOrFail($id);
        
        return view('map.detail', compact('place'));
    }
}
