<?php

namespace Database\Seeders;

use App\Models\Club;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Adds demo students with registrations and club memberships spread over the
 * last 6 months, so the dashboard charts have something to show.
 * Safe to run several times: it never duplicates a student or a registration.
 *
 * Run:  php artisan db:seed --class=StudentSeeder
 */
class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $names = [
            'Amine Ben Salah', 'Yasmine Trabelsi', 'Mohamed Gharbi', 'Ines Jlassi', 'Sami Khelifi',
            'Nour Mansouri', 'Rania Ben Ali', 'Khalil Chaabane', 'Sarra Hammami', 'Oussama Dridi',
            'Mariem Bouzid', 'Aymen Karray', 'Hiba Sassi', 'Walid Mejri', 'Emna Ayari',
            'Fedi Zouari', 'Dorra Belhaj', 'Skander Ouni', 'Rim Ferchichi', 'Hatem Bouslama',
            'Lina Cherif', 'Anis Rezgui', 'Cyrine Maatoug', 'Bilel Nasri', 'Salma Gargouri',
            'Zied Tlili', 'Ghada Hamdi', 'Marwen Abidi', 'Asma Kallel', 'Rami Souissi',
            'Molka Jebali', 'Taha Sfaxi', 'Eya Mrad', 'Nizar Lahmar', 'Yosra Haddad',
            'Firas Baccar', 'Chaima Neji', 'Hamza Dhouib', 'Amel Bouaziz', 'Seif Ben Youssef',
        ];

        $clubs = Club::all();
        $events = Event::all();

        if ($clubs->isEmpty() || $events->isEmpty()) {
            $this->command?->warn('Run the main seeder first: no clubs or events found.');

            return;
        }

        // Random moment in the last N days, never later than $limit (when given).
        $randomDate = function (int $daysAgoMax, $limit = null) {
            $date = now()->subDays(random_int(0, $daysAgoMax))->subMinutes(random_int(0, 1000));
            if ($limit && $date->gt($limit)) {
                $date = $limit->copy()->subDays(random_int(1, 20));
            }

            return $date;
        };

        foreach ($names as $i => $name) {
            $student = User::firstOrCreate(
                ['email' => 'student'.($i + 3).'@univ.test'],
                ['name' => $name, 'password' => 'password']
            );

            // Join 1 to 3 random clubs.
            foreach ($clubs->random(min($clubs->count(), random_int(1, 3))) as $club) {
                $when = $randomDate(150);
                DB::table('club_members')->insertOrIgnore([
                    'user_id' => $student->id, 'club_id' => $club->id,
                    'created_at' => $when, 'updated_at' => $when,
                ]);
            }

            // Register for 1 to 4 random events, never above capacity.
            foreach ($events->random(min($events->count(), random_int(1, 4))) as $event) {
                $taken = DB::table('registrations')->where('event_id', $event->id)->count();
                if ($taken >= $event->capacity) {
                    continue;
                }
                $when = $randomDate(150, $event->start_date);
                DB::table('registrations')->insertOrIgnore([
                    'user_id' => $student->id, 'event_id' => $event->id,
                    'created_at' => $when, 'updated_at' => $when,
                ]);
            }
        }
    }
}
