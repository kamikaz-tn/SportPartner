<?php

namespace Database\Seeders;

use App\Models\SportSpot;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'sport' => 'padel',
            'level' => 'intermediate',
            'city' => 'Casablanca',
            'goals' => 'Play padel twice a week, train at the gym thrice a week.',
            'bio' => 'Looking for committed partners with consistent schedules.',
        ]);

        User::factory(10)->create();

        $spots = [
            ['name' => 'Iron Gym Casa',       'type' => 'gym',     'city' => 'Casablanca', 'address' => 'Boulevard Zerktouni'],
            ['name' => 'Padel Club Anfa',     'type' => 'padel',   'city' => 'Casablanca', 'address' => 'Anfa Park'],
            ['name' => 'Corniche Run Loop',   'type' => 'running', 'city' => 'Casablanca', 'address' => 'Ain Diab Corniche'],
            ['name' => 'Power House Rabat',   'type' => 'gym',     'city' => 'Rabat',      'address' => 'Avenue Mohammed V'],
            ['name' => 'Padel Hub Rabat',     'type' => 'padel',   'city' => 'Rabat',      'address' => 'Hay Riad'],
            ['name' => 'Bouregreg Trail',     'type' => 'running', 'city' => 'Rabat',      'address' => 'Bouregreg Marina'],
            ['name' => 'Atlas Fitness',       'type' => 'gym',     'city' => 'Marrakech',  'address' => 'Gueliz'],
            ['name' => 'Padel Marrakech',     'type' => 'padel',   'city' => 'Marrakech',  'address' => 'Route de Targa'],
            ['name' => 'Tangier Bay Run',     'type' => 'running', 'city' => 'Tangier',    'address' => 'Avenue Mohammed VI'],
            ['name' => 'Agadir Beach Gym',    'type' => 'gym',     'city' => 'Agadir',     'address' => 'Boulevard du 20 Août'],
        ];

        foreach ($spots as $spot) {
            SportSpot::create($spot);
        }
    }
}
