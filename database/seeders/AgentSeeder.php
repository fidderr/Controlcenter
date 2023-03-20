<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Agent;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Agent::insert( [
            'agent_id'=>-10,
            'naam'=>'BasiCall',
            'login'=>'bc',
            'wachtwoord'=>'*A15596FA38EF6991D209D6C8FB901E6CD3414C22',
            'nawerk'=>'0',
            'nawerktijd'=>'15',
            'uitgebreid'=>'0',
            'inbound_keuze_scherm'=>'1',
            'uitbelnummer'=>'',
            'personeelscode'=>'',
            'geslacht'=>'',
            'straatnaam'=>'',
            'hnr'=>'',
            'hnr_toev'=>'',
            'postcode'=>'',
            'woonplaats'=>'',
            'telefoon'=>'',
            'mobiel_nr'=>'',
            'email'=>'',
            'gebdatum'=>'',
            'gebplaats'=>'',
            'idnummer'=>'',
            'bsn'=>'',
            'reknr'=>'',
            'start_datum'=>'0000-00-00 00:00:00',
            'einde_proeftijd'=>'0000-00-00 00:00:00',
            'indienst_datum'=>'0000-00-00 00:00:00',
            'uitdienst_datum'=>'0000-00-00 00:00:00',
            'uitdienst_opmerking'=>NULL,
            'reiskosten'=>'0',
            'reiskosten_bedrag'=>'0.00',
            'contract_uren'=>'0.00',
            'voorkeurs_uren'=>'0.00',
            'beschik_regeling'=>'-1',
            'type'=>'1',
            'controlcenter_popup'=>'0',
            'uitzendbureau_id'=>'-1',
            'uurloon'=>'0.00',
            'api_pas_id'=>'-1',
            'aangemaakt_datum'=>'0000-00-00 00:00:00',
            'aangemaakt_door'=>'-1',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>'0000-00-00 00:00:00',
            'remember_token'=>NULL,
            'api_token'=>NULL,
            'inbound_geluidswaarschuwing'=>'0',
            'inlog_nieuw'=>'1',
            'inlog_oud'=>'1',
            'chat_functie'=>'1',
            'inloggen2fa'=>'0'
            ] );
    }
}
