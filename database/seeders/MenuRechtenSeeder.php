<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuRechtenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'betalingen',
            'volgnr'=>'10',
            'route'=>'betalingen',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'9',
            'menu_naam_web'=>'betalingen',
            'webcc_only'=>'1',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'licenties',
            'volgnr'=>'10',
            'route'=>'licenties',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'9',
            'menu_naam_web'=>'licenties',
            'webcc_only'=>'1',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'agentstatus',
            'volgnr'=>'10',
            'route'=>'agentstatus',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'2',
            'menu_naam_web'=>'agentstatus',
            'webcc_only'=>'1',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'Chatgeschiedenis',
            'volgnr'=>'20',
            'route'=>'chatgeschiedenis',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'chatgeschiedenis',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'Omzetrapportage',
            'volgnr'=>'80',
            'route'=>'omzet',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'omzet',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'Copy project',
            'volgnr'=>'30',
            'route'=>'copyproject',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'8',
            'menu_naam_web'=>'copyproject',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'E-mail accounts',
            'volgnr'=>'60',
            'route'=>'emailaccounts',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'3',
            'menu_naam_web'=>'emailaccounts',
            'webcc_only'=>'1',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Blacklist',
            'volgnr'=>'100',
            'route'=>'blacklist',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'blacklist',
            'webcc_only'=>'1',
            'volgnr_oudecc'=>'120'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'Logging',
            'volgnr'=>'70',
            'route'=>'logging',
            'bc_only'=>'1',
            'hoofdmenu_id'=>'8',
            'menu_naam_web'=>'logging',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'Custom rapportages',
            'volgnr'=>'40',
            'route'=>'custom-rapportage',
            'bc_only'=>'1',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'custom-rapportage',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'Script wizard',
            'volgnr'=>'90',
            'route'=>'projectmaken',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'projectmaken',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'FTP Config',
            'volgnr'=>'60',
            'route'=>'ftpconfig',
            'bc_only'=>'1',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'ftpconfig',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'webcc',
            'menu_naam'=>'Dashboard',
            'volgnr'=>'50',
            'route'=>'dashboard',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'1',
            'menu_naam_web'=>'dashboard',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Batch resultcode',
            'volgnr'=>'50',
            'route'=>'batch-resultcode',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'75'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Agenttijdlijn',
            'volgnr'=>'30',
            'route'=>'agent-tijdlijn',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'agent-tijdlijn',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'35'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'Bulletin board',
            'volgnr'=>'40',
            'route'=>'bulletin',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'3',
            'menu_naam_web'=>'bulletin',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'55'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Project groepen',
            'volgnr'=>'130',
            'route'=>'projectgroepen',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'projectgroepen',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'15'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Instellingen',
            'menu_naam'=>'Firewall',
            'volgnr'=>'10',
            'route'=>'firewall',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'8',
            'menu_naam_web'=>'firewall',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'40'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Sms verzonden',
            'volgnr'=>'140',
            'route'=>'sms-verzonden',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'sms-verzonden',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'95'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Inbound',
            'menu_naam'=>'Service Level rapportage e-mail',
            'volgnr'=>'150',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'135'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Nieuw Project',
            'volgnr'=>'110',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'Agenda overzicht',
            'volgnr'=>'30',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'45'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'Postcode\'s blokkeren',
            'volgnr'=>'50',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'115'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Instellingen',
            'menu_naam'=>'SIP Trunk',
            'volgnr'=>'40',
            'route'=>'sip-trunk',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'8',
            'menu_naam_web'=>'sip-trunk',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'30'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Instellingen',
            'menu_naam'=>'Postcode database',
            'volgnr'=>'30',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'20'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Instellingen',
            'menu_naam'=>'Meeluister toestel',
            'volgnr'=>'20',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Query uitvoeren',
            'volgnr'=>'120',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'140'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Upload',
            'volgnr'=>'160',
            'route'=>'uploadrapportage',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'upload',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'130'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Voicelogs',
            'volgnr'=>'170',
            'route'=>'voicelog',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'voicelog',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'120'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'BMN ontdubbelling',
            'volgnr'=>'80',
            'route'=>'bmnontdubbeling',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'bmn-ontdubbelen',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'110'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'BMN IVR',
            'volgnr'=>'70',
            'route'=>'bmn-ivr',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'bmn-ivr',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'100'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Email verzonden',
            'volgnr'=>'100',
            'route'=>'email-verzonden',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'email-verzonden',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'90'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Agent rapportage',
            'volgnr'=>'10',
            'route'=>'agentrapportage',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'agentrapportage',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'80'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Batch',
            'volgnr'=>'40',
            'route'=>'batch',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'batch',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'70'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Bereik',
            'volgnr'=>'60',
            'route'=>'bereik',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'bereik',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'60'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'CDR',
            'volgnr'=>'90',
            'route'=>'cdr',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'cdr',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'50'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Resultcodes',
            'volgnr'=>'130',
            'route'=>'resultcode-rapportage',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'resultcode-rapportage',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'40'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Status verdeling',
            'volgnr'=>'150',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'30'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Agent uren',
            'volgnr'=>'20',
            'route'=>'agent-uren',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'agent-uren',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'20'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Rapportage',
            'menu_naam'=>'Ingelogde tijd',
            'volgnr'=>'110',
            'route'=>'ingelogde-tijden',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'ingelogde-tijden',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Planning',
            'menu_naam'=>'Project shifts',
            'volgnr'=>'60',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'80'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Planning',
            'menu_naam'=>'Beschikbaarheid wijzigen',
            'volgnr'=>'20',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'70'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Planning',
            'menu_naam'=>'Absentielijst',
            'volgnr'=>'10',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'60'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Planning',
            'menu_naam'=>'Dagtekenlijst',
            'volgnr'=>'30',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'50'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Planning',
            'menu_naam'=>'Verlofaanvragen',
            'volgnr'=>'70',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'40'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Planning',
            'menu_naam'=>'Wijzigingsverzoeken',
            'volgnr'=>'80',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'30'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Planning',
            'menu_naam'=>'Planning wijzigen',
            'volgnr'=>'50',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'20'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Planning',
            'menu_naam'=>'Planning inzien',
            'volgnr'=>'40',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Inbound',
            'menu_naam'=>'Service Level rapportage',
            'volgnr'=>'140',
            'route'=>'service-level-rapportage',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'6',
            'menu_naam_web'=>'service-level-rapportage',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'130'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Inbound',
            'menu_naam'=>'Inbound lijn toekennen',
            'volgnr'=>'120',
            'route'=>'inboundlijnen',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'5',
            'menu_naam_web'=>'inboundlijnen',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'120'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Inbound',
            'menu_naam'=>'Inbound Monitor',
            'volgnr'=>'130',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'110'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'Volledige recordings',
            'volgnr'=>'110',
            'route'=>'recordings',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'5',
            'menu_naam_web'=>'recordings',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'100'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'Voicelogs overhalen',
            'volgnr'=>'100',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'90'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'CDR zoeken',
            'volgnr'=>'20',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'80'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'Record zoeken',
            'volgnr'=>'70',
            'route'=>'record-zoeken',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'5',
            'menu_naam_web'=>'record-zoeken',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'70'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'Algemene TBA\'s',
            'volgnr'=>'10',
            'route'=>'terugbel-afspraken',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'5',
            'menu_naam_web'=>'terugbel-afspraken',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'60'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'Persoonlijke TBA\'s',
            'volgnr'=>'40',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'50'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'Resultcode beheer',
            'volgnr'=>'80',
            'route'=>'resultcode-beheer',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'5',
            'menu_naam_web'=>'resultcode-beheer',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'40'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'Dialer beheer',
            'volgnr'=>'30',
            'route'=>'dialer-settings',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'5',
            'menu_naam_web'=>'dialer-settings',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'30'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'Scorebord',
            'volgnr'=>'90',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'20'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Operatie beheer Outbound',
            'menu_naam'=>'Realtime Monitor',
            'volgnr'=>'60',
            'route'=>'realtime-monitor',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'5',
            'menu_naam_web'=>'realtime-monitor',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Project specifiek',
            'volgnr'=>'140',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'110'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Bel-Me-Niet ontdubbelen',
            'volgnr'=>'80',
            'route'=>'bmn-ontdubbelen',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'bmn-ontdubbelen',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'100'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Bel-Me-Niet exporteren',
            'volgnr'=>'70',
            'route'=>'bmn-exporteren',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'bmn-exporteren',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'90'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Adressen verrijken',
            'volgnr'=>'40',
            'route'=>'adressen-verrijken',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'adressen-verrijken',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'80'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Adressen verwijderen',
            'volgnr'=>'50',
            'route'=>'adressen-verwijderen',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'adressen-verwijderen',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'70'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Adressen exporteren',
            'volgnr'=>'10',
            'route'=>'adressen-exporteren',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'adressen-exporteren',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'60'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Adressen importeren',
            'volgnr'=>'20',
            'route'=>'adressen-importeren',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'adressen-importeren',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'50'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Beschikbaar overzicht',
            'volgnr'=>'90',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'40'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Adressen overzicht',
            'volgnr'=>'30',
            'route'=>'adressenoverzicht',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'adressenoverzicht',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'30'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Batch groepen',
            'volgnr'=>'60',
            'route'=>'batchgroepen',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'batchgroepen',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'20'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Project beheer',
            'menu_naam'=>'Project beheer',
            'volgnr'=>'120',
            'route'=>'projectbeheer',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'4',
            'menu_naam_web'=>'projectbeheer',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'Script Player',
            'volgnr'=>'120',
            'route'=>'scriptplayer',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'3',
            'menu_naam_web'=>'scriptplayer',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'80'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'Script Editor',
            'volgnr'=>'110',
            'route'=>'scriptedit',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'3',
            'menu_naam_web'=>'scriptedit',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'70'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'FAQ beheer',
            'volgnr'=>'80',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'60'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'Doorverbindnummers',
            'volgnr'=>'50',
            'route'=>'doorverbindnummers',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'3',
            'menu_naam_web'=>'doorverbindnummers',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'50'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'Agenda inzien',
            'volgnr'=>'20',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'40'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'Agenda beheer',
            'volgnr'=>'10',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'30'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'Sms templates',
            'volgnr'=>'130',
            'route'=>'sms',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'3',
            'menu_naam_web'=>'sms',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'20'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'E-mail templates',
            'volgnr'=>'70',
            'route'=>'email',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'3',
            'menu_naam_web'=>'email',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'Inluister rechten',
            'volgnr'=>'100',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'90'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Callcenter beheer',
            'menu_naam'=>'Inluister accounts',
            'volgnr'=>'90',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'80'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Agent beheer',
            'menu_naam'=>'Agent beoordeling',
            'volgnr'=>'40',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'70'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Agent beheer',
            'menu_naam'=>'Handmatige uren',
            'volgnr'=>'60',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'60'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Agent beheer',
            'menu_naam'=>'Agent groepen',
            'volgnr'=>'50',
            'route'=>'groepen',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'2',
            'menu_naam_web'=>'groepen',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'50'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Agent beheer',
            'menu_naam'=>'Projecten toekennen',
            'volgnr'=>'70',
            'route'=>'projecten',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'2',
            'menu_naam_web'=>'projecten',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'40'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Agent beheer',
            'menu_naam'=>'Account overzicht',
            'volgnr'=>'10',
            'route'=>'',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'-1',
            'menu_naam_web'=>'',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'30'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Agent beheer',
            'menu_naam'=>'Account rechten',
            'volgnr'=>'20',
            'route'=>'autorisatiebeheer',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'2',
            'menu_naam_web'=>'autorisatiebeheer',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'20'
            ] );



            Menu::create( [
            'menu_id'=>NULL,
            'hoofdmenu'=>'Agent beheer',
            'menu_naam'=>'Accounts',
            'volgnr'=>'30',
            'route'=>'agenten',
            'bc_only'=>'0',
            'hoofdmenu_id'=>'2',
            'menu_naam_web'=>'agenten',
            'webcc_only'=>'0',
            'volgnr_oudecc'=>'10'
            ] );
    }
}
