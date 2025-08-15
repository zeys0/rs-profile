<?php
namespace App\Console\Commands;

use App\Models\Doctor;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateDoctorSlugs extends Command
{
    protected $signature = 'app:generate-doctor-slugs';
    protected $description = 'Generate slugs for existing doctors who do not have one';

    public function handle()
    {
        $doctors = Doctor::whereNull('slug')->get();
        if ($doctors->isEmpty()) {
            $this->info('All doctors already have slugs. Nothing to do.');
            return 0;
        }

        $this->info("Found {$doctors->count()} doctors without a slug. Generating now...");

        foreach ($doctors as $doctor) {
            // Gunakan logic yang sama seperti di model, tapi lebih sederhana untuk satu kali jalan
            $slug = Str::slug($doctor->name);
            if (Doctor::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . $doctor->id; // Cara simpel untuk memastikan unik
            }
            $doctor->slug = $slug;
            $doctor->save();
            $this->line("Generated slug '{$slug}' for Dr. {$doctor->name}");
        }

        $this->info('Slug generation complete!');
        return 0;
    }
}