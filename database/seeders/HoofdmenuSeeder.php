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
            'hoofdmenu_icon'=>'far fa-tachometer-alt-fast',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'agent-managment',
            'hoofdmenu_icon'=>'far fa-user-friends',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'callcenter-managment',
            'hoofdmenu_icon'=>'far fa-building',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'project-managment',
            'hoofdmenu_icon'=>'far fa-briefcase',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'operation-managment',
            'hoofdmenu_icon'=>'far fa-headset',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'report',
            'hoofdmenu_icon'=>'far fa-chart-pie',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'custom-report',
            'hoofdmenu_icon'=>'far fa-user-chart',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'settings',
            'hoofdmenu_icon'=>'far fa-cog',
        ],
        [
            'hoofdmenu_id'=>NULL,
            'hoofdmenu_naam'=>'license-managment',
            'hoofdmenu_icon'=>'far fa-eur',
        ]
     ]);
    }
}
