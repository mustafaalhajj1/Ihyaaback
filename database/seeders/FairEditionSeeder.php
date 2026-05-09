<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FairEditionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    \App\Models\FairEdition::create([
        'start_date' => '2026-06-01',
        'end_date' => '2026-06-15',
        'location_details' => 'مركز المعارض الدولي - دمشق',
        'theme' => 'إحياء الثقافة والقراءة',
        'status(upcoming,active,completed)' => 'upcoming',
        'map_url' => 'https://maps.example.com/fair-plan'
    ]);
}
}
