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
        Agent::create( [
            'agent_id'=>NULL,
            'naam'=>'Basicall',
            'login'=>'bc',
            'wachtwoord'=>'$2y$10$Iesvz/vPehMJx9LiKSYKV.yFOpEXv5kqbmc1KCMj4rOeyXALMtRVG',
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
            'start_datum'=>NULL,
            'einde_proeftijd'=>NULL,
            'indienst_datum'=>NULL,
            'uitdienst_datum'=>NULL,
            'uitdienst_opmerking'=>NULL,
            'reiskosten'=>'0',
            'reiskosten_bedrag'=>NULL,
            'contract_uren'=>NULL,
            'voorkeurs_uren'=>NULL,
            'beschik_regeling'=>'-1',
            'type'=>'1',
            'controlcenter_popup'=>'0',
            'uitzendbureau_id'=>'-1',
            'uurloon'=>NULL,
            'api_pas_id'=>'-1',
            'aangemaakt_datum'=>NULL,
            'aangemaakt_door'=>'-1',
            'verwijderd'=>'0',
            'verwijderd_door'=>'-1',
            'verwijderd_datum'=>NULL,
            'remember_token'=>NULL,
            'api_token'=>NULL,
            'inbound_geluidswaarschuwing'=>'0',
            'inlog_nieuw'=>NULL,
            'inlog_oud'=>NULL,
            'chat_functie'=>'1',
            'inloggen2fa'=>'0'
            ] );
    }
}
