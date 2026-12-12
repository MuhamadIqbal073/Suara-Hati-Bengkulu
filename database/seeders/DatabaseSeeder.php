<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $event = Event::firstOrCreate(
            ['name' => 'Suara Hati Bengkulu'],
            [
                'description' => 'Kajian dan Tabligh Akbar Suara Hati Bengkulu.',
                'event_date' => '2026-11-06 17:00:00',
                'venue' => 'Ballroom Mercure Hotel Bengkulu',
                'location' => 'Bengkulu',
            ]
        );

        $event->ticketTypes()->firstOrCreate(
            ['name' => 'Regular'],
            [
                'price' => 195000,
                'quota' => null,
                'sold' => 0,
            ]
        );

        $admin = Admin::firstOrNew(['email' => 'admin@suara-hati.id']);
        $admin->name = 'Administrator';
        $admin->password = Hash::make('Admin123!');
        $admin->save();
    }
}
