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
            'hoofdmenu_icon'=>'i-ph-house',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'agent-managment',
            'hoofdmenu_icon'=>'i-ph-users',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'callcenter-managment',
            'hoofdmenu_icon'=>'i-ph-buildings',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'project-managment',
            'hoofdmenu_icon'=>'i-ph-projector-screen-chart',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'operation-managment',
            'hoofdmenu_icon'=>'i-ph-headset',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'report',
            'hoofdmenu_icon'=>'i-ph-chart-pie-slice',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'custom-report',
            'hoofdmenu_icon'=>'i-ph-chart-pie-slice',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'settings',
            'hoofdmenu_icon'=>'i-ph-gear',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'license-managment',
            'hoofdmenu_icon'=>'i-ph-currency-eur',
        ]
     ]);
    }
}
