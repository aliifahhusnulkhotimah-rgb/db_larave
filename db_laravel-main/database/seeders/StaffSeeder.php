<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i <= 6; $i++) {
            DB::table('staff')->insert(
                [
                    'nip' => fake()->unique()->numerify('###'),
                    'nama' => fake()->name(),
                    'gender' => fake()->randomElement(['L', 'P']),
                    'alamat' => fake()->address(),
                    'email' => fake()->unique()->safeEmail(),
                    'foto' => 'profile.jpg',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
