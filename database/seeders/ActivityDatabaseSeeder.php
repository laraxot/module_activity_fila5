<?php

declare(strict_types=1);

namespace Modules\Activity\Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Orchestratore Activity — N modelli owner = N {Model}Seeder (regola Laraxot).
 */
class ActivityDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->command !== null) {
<<<<<<< HEAD

            $this->command->info('ActivityDatabaseSeeder: entity seeders…');

=======
            $this->command->info('ActivityDatabaseSeeder: entity seeders…');
>>>>>>> laraxot/dev
        }

        $this->call([
            ActivitySeeder::class,
            SnapshotSeeder::class,
            StoredEventSeeder::class,
        ]);

        if ($this->command !== null) {
<<<<<<< HEAD

            $this->command->info('ActivityDatabaseSeeder: completato.');

=======
            $this->command->info('ActivityDatabaseSeeder: completato.');
>>>>>>> laraxot/dev
        }
    }
}
