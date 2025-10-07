<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Plan::create([
            'name' => 'Basic',
            'price' => 10,
            'description' => 'Basic plan'
        ]);

        Plan::create([
            'name' => 'Pro',
            'price' => 20,
            'description' => 'Pro plan'
        ]);

        Plan::create([
            'name' => 'Enterprise',
            'price' => 50,
            'description' => 'Enterprise plan'
        ]);
    }
}
