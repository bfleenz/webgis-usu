<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Enable PostGIS extension
        DB::statement('CREATE EXTENSION IF NOT EXISTS postgis');
        
        Schema::create('worship_places', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category'); // Masjid, Gereja, Vihara, Pura, Klenteng
            $table->text('address');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->text('description')->nullable();
            $table->string('contact')->nullable();
            $table->string('operational_hours')->nullable();
            $table->string('photo')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        // Add PostGIS geometry column
        DB::statement('ALTER TABLE worship_places ADD COLUMN geom geometry(Point, 4326)');
        
        // Create spatial index
        DB::statement('CREATE INDEX worship_places_geom_idx ON worship_places USING GIST (geom)');
        
        // Create trigger to auto-update geom from lat/lng
        DB::statement('
            CREATE OR REPLACE FUNCTION update_geom_from_lat_lng()
            RETURNS TRIGGER AS $$
            BEGIN
                NEW.geom = ST_SetSRID(ST_MakePoint(NEW.longitude, NEW.latitude), 4326);
                RETURN NEW;
            END;
            $$ LANGUAGE plpgsql;
        ');
        
        DB::statement('
            CREATE TRIGGER worship_places_geom_trigger
            BEFORE INSERT OR UPDATE ON worship_places
            FOR EACH ROW
            EXECUTE FUNCTION update_geom_from_lat_lng();
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP TRIGGER IF EXISTS worship_places_geom_trigger ON worship_places');
        DB::statement('DROP FUNCTION IF EXISTS update_geom_from_lat_lng()');
        Schema::dropIfExists('worship_places');
    }
};
