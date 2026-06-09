<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class WorshipPlace extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'address',
        'latitude',
        'longitude',
        'description',
        'contact',
        'operational_hours',
        'photo',
        'is_active',
        'created_by'
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_active' => 'boolean',
    ];

    protected $appends = ['geojson', 'photo_url'];

    /**
     * Get fully qualified URL for photo
     */
    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : null;
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function activityLogs()
    {
        return $this->morphMany(ActivityLog::class, 'model');
    }

    /**
     * Get GeoJSON representation
     */
    public function getGeojsonAttribute()
    {
        return [
            'type' => 'Feature',
            'geometry' => [
                'type' => 'Point',
                'coordinates' => [(float)$this->longitude, (float)$this->latitude]
            ],
            'properties' => [
                'id' => $this->id,
                'name' => $this->name,
                'category' => $this->category,
                'address' => $this->address,
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
                'description' => $this->description,
                'contact' => $this->contact,
                'operational_hours' => $this->operational_hours,
                'photo' => $this->photo ? asset('storage/' . $this->photo) : null,
                'is_active' => $this->is_active,
            ]
        ];
    }

    /**
     * Get all places as GeoJSON FeatureCollection
     */
    public static function getGeoJSONCollection($filters = [])
    {
        $query = self::where('is_active', true);

        if (isset($filters['category']) && $filters['category']) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['search']) && $filters['search']) {
            $query->where(function($q) use ($filters) {
                $q->where('name', 'ILIKE', '%' . $filters['search'] . '%')
                  ->orWhere('address', 'ILIKE', '%' . $filters['search'] . '%');
            });
        }

        $places = $query->get();

        return [
            'type' => 'FeatureCollection',
            'features' => $places->map->geojson
        ];
    }

    /**
     * Get distance from a point (in kilometers)
     */
    public function getDistanceFrom($latitude, $longitude)
    {
        $result = DB::selectOne("
            SELECT ST_Distance(
                geom::geography,
                ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography
            ) / 1000 as distance
            FROM worship_places
            WHERE id = ?
        ", [$longitude, $latitude, $this->id]);

        return round($result->distance, 2);
    }

    /**
     * Find nearby places
     */
    public static function findNearby($latitude, $longitude, $radiusKm = 5, $limit = 10)
    {
        return self::select('worship_places.*')
            ->selectRaw("
                ST_Distance(
                    geom::geography,
                    ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography
                ) / 1000 as distance
            ", [$longitude, $latitude])
            ->where('is_active', true)
            ->whereRaw("
                ST_DWithin(
                    geom::geography,
                    ST_SetSRID(ST_MakePoint(?, ?), 4326)::geography,
                    ?
                )
            ", [$longitude, $latitude, $radiusKm * 1000])
            ->orderBy('distance')
            ->limit($limit)
            ->get();
    }

    /**
     * Get statistics by category
     */
    public static function getStatistics()
    {
        return self::select('category', DB::raw('count(*) as total'))
            ->where('is_active', true)
            ->groupBy('category')
            ->get()
            ->pluck('total', 'category')
            ->toArray();
    }
}
