<?php

namespace Database\Seeders;

use App\Models\AccountGroep;
use Illuminate\Database\Seeder;

class AccountGroepSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Accountgroep::create([
            'groep_id' => null,
            'naam' => 'Admin',
            'verwijderd' => '0',
            'verwijderd_door' => '-1',
            'verwijderd_datum' => null,
            'niveau' => '1',
        ]);

        Accountgroep::create([
            'groep_id' => null,
            'naam' => 'Directie',
            'verwijderd' => '0',
            'verwijderd_door' => '-1',
            'verwijderd_datum' => null,
            'niveau' => '2',
        ]);

        Accountgroep::create([
            'groep_id' => null,
            'naam' => 'CCM',
            'verwijderd' => '0',
            'verwijderd_door' => '-1',
            'verwijderd_datum' => null,
            'niveau' => '3',
        ]);

        Accountgroep::create([
            'groep_id' => null,
            'naam' => 'HR',
            'verwijderd' => '0',
            'verwijderd_door' => '-1',
            'verwijderd_datum' => null,
            'niveau' => '4',
        ]);

        Accountgroep::create([
            'groep_id' => null,
            'naam' => 'Teamleider',
            'verwijderd' => '0',
            'verwijderd_door' => '-1',
            'verwijderd_datum' => null,
            'niveau' => '5',
        ]);

        Accountgroep::create([
            'groep_id' => null,
            'naam' => 'Dataquality',
            'verwijderd' => '0',
            'verwijderd_door' => '-1',
            'verwijderd_datum' => null,
            'niveau' => '6',
        ]);

        Accountgroep::create([
            'groep_id' => null,
            'naam' => 'Coaches',
            'verwijderd' => '0',
            'verwijderd_door' => '-1',
            'verwijderd_datum' => null,
            'niveau' => '7',
        ]);

        Accountgroep::create([
            'groep_id' => null,
            'naam' => 'Receptie',
            'verwijderd' => '0',
            'verwijderd_door' => '-1',
            'verwijderd_datum' => null,
            'niveau' => '8',
        ]);

        Accountgroep::create([
            'groep_id' => null,
            'naam' => 'Agent',
            'verwijderd' => '0',
            'verwijderd_door' => '-1',
            'verwijderd_datum' => null,
            'niveau' => '9',
        ]);
    }
}
