<?php

namespace Database\Seeders;

use App\Models\Agent;
use Illuminate\Database\Seeder;

class AgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Agent::create([
            'agent_id' => -10,
            'naam' => 'Basicall',
            'login' => 'bc',
            'wachtwoord' => '$2a$12$3CE9QS7wFb5F1Zrl0MxFBOWWURxo7wvfkiN69YmZlK77yy9IKnqIe',
            'nawerk' => '0',
            'nawerktijd' => '15',
            'uitgebreid' => '0',
            'inbound_keuze_scherm' => '1',
            'uitbelnummer' => '',
            'personeelscode' => '',
            'geslacht' => '',
            'straatnaam' => '',
            'hnr' => '',
            'hnr_toev' => '',
            'postcode' => '',
            'woonplaats' => '',
            'telefoon' => '',
            'mobiel_nr' => '',
            'email' => '',
            'gebdatum' => '',
            'gebplaats' => '',
            'idnummer' => '',
            'bsn' => '',
            'reknr' => '',
            'start_datum' => null,
            'einde_proeftijd' => null,
            'indienst_datum' => null,
            'uitdienst_datum' => null,
            'uitdienst_opmerking' => null,
            'reiskosten' => '0',
            'reiskosten_bedrag' => null,
            'contract_uren' => null,
            'voorkeurs_uren' => null,
            'beschik_regeling' => '-1',
            'type' => '1',
            'controlcenter_popup' => '0',
            'uitzendbureau_id' => '-1',
            'uurloon' => null,
            'api_pas_id' => '-1',
            'aangemaakt_datum' => null,
            'aangemaakt_door' => '-1',
            'verwijderd' => '0',
            'verwijderd_door' => '-1',
            'verwijderd_datum' => null,
            'remember_token' => null,
            'api_token' => null,
            'inbound_geluidswaarschuwing' => '0',
            'inlog_nieuw' => null,
            'inlog_oud' => null,
            'chat_functie' => '1',
            'inloggen2fa' => '0',
        ]);
    }
}
