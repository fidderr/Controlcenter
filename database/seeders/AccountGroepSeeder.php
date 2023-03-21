<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\AccountGroep;

class AccountGroepSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Accountgroep::create( [
            'groep_id'=>NULL,
            'naam'=>'Admin',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>NULL,
            'niveau'=>'1'
            ] );



            Accountgroep::create( [
            'groep_id'=>NULL,
            'naam'=>'Directie',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>NULL,
            'niveau'=>'2'
            ] );



            Accountgroep::create( [
            'groep_id'=>NULL,
            'naam'=>'CCM',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>NULL,
            'niveau'=>'3'
            ] );



            Accountgroep::create( [
            'groep_id'=>NULL,
            'naam'=>'HR',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>NULL,
            'niveau'=>'4'
            ] );



            Accountgroep::create( [
            'groep_id'=>NULL,
            'naam'=>'Teamleider',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>NULL,
            'niveau'=>'5'
            ] );



            Accountgroep::create( [
            'groep_id'=>NULL,
            'naam'=>'Dataquality',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>NULL,
            'niveau'=>'6'
            ] );



            Accountgroep::create( [
            'groep_id'=>NULL,
            'naam'=>'Coaches',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>NULL,
            'niveau'=>'7'
            ] );



            Accountgroep::create( [
            'groep_id'=>NULL,
            'naam'=>'Receptie',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>NULL,
            'niveau'=>'8'
            ] );



            Accountgroep::create( [
            'groep_id'=>NULL,
            'naam'=>'Agent',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>NULL,
            'niveau'=>'9'
            ] );
    }
}
