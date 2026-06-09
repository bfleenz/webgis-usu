<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\WorshipPlace;

class GenerateLocationMarkdown extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-location-markdown';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate DATA_LOKASI.md from seeded database worship places';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $places = WorshipPlace::orderBy('category')->orderBy('name')->get();

        $md = "# Data Tempat Ibadah - SacredUSU WebGIS (Radius 1KM Pondok Betani)\n\n";
        $md .= "Diperbarui pada: " . date('d F Y') . "\n\n";
        $md .= "Dokumen ini berisi daftar lengkap tempat ibadah di sekitar Universitas Sumatera Utara (khususnya wilayah Gg. Susuk, Jl. Abdul Hakim, dan sekitarnya) yang digunakan dalam aplikasi WebGIS.\n\n";

        $md .= "| No | Kategori | Nama Tempat Ibadah | Alamat | Koordinat (Lat, Lng) |\n";
        $md .= "|---|---|---|---|---|\n";

        $count = 1;
        foreach ($places as $place) {
            $md .= sprintf(
                "| %d | %s | %s | %s | %s, %s |\n",
                $count++,
                $place->category,
                $place->name,
                $place->address,
                $place->latitude,
                $place->longitude
            );
        }

        $md .= "\n---\n*Total Data: " . $places->count() . " Tempat Ibadah*\n";

        file_put_contents(base_path('DATA_LOKASI.md'), $md);

        $this->info("DATA_LOKASI.md generated successfully with " . $places->count() . " records.");
        return Command::SUCCESS;
    }
}
