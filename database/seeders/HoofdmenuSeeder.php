<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HoofdMenu;

class HoofdmenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Hoofdmenu::insert([
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'dashboard',
            'hoofdmenu_route'=>'',
            'hoofdmenu_icon'=>'far fa-tachometer-alt-fast',
            'hoofdmenu_volgnr'=>'10'
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'agent-beheer',
            'hoofdmenu_route'=>'agent-beheer',
            'hoofdmenu_icon'=>'far fa-user-friends',
            'hoofdmenu_volgnr'=>'20'
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'callcenter-beheer',
            'hoofdmenu_route'=>'callcenter-beheer',
            'hoofdmenu_icon'=>'far fa-building',
            'hoofdmenu_volgnr'=>'30'
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'project-beheer',
            'hoofdmenu_route'=>'project-beheer',
            'hoofdmenu_icon'=>'far fa-briefcase',
            'hoofdmenu_volgnr'=>'40'
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'operatie-beheer',
            'hoofdmenu_route'=>'operatie-beheer',
            'hoofdmenu_icon'=>'far fa-headset',
            'hoofdmenu_volgnr'=>'50'
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'rapportage',
            'hoofdmenu_route'=>'rapportage',
            'hoofdmenu_icon'=>'far fa-chart-pie',
            'hoofdmenu_volgnr'=>'60'
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'custom-rapportage',
            'hoofdmenu_route'=>'custom-rapportage',
            'hoofdmenu_icon'=>'far fa-user-chart',
            'hoofdmenu_volgnr'=>'70'
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'instellingen',
            'hoofdmenu_route'=>'instellingen',
            'hoofdmenu_icon'=>'far fa-cog',
            'hoofdmenu_volgnr'=>'80'
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'licentie-beheer',
            'hoofdmenu_route'=>'licentie-beheer',
            'hoofdmenu_icon'=>'far fa-eur',
            'hoofdmenu_volgnr'=>'79'
        ]
     ]);
    }
}
