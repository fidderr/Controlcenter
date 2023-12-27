<?php

namespace Database\Seeders;

use App\Models\HoofdMenu;
use Illuminate\Database\Seeder;

class HoofdmenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Hoofdmenu::insert([
            [
                'hoofdmenu_id' => null,
                'hoofdmenu_naam' => 'dashboard',
                'hoofdmenu_icon' => 'i-ph-house',
            ],
            [
                'hoofdmenu_id' => null,
                'hoofdmenu_naam' => 'agent-managment',
                'hoofdmenu_icon' => 'i-ph-users',
            ],
            [
                'hoofdmenu_id' => null,
                'hoofdmenu_naam' => 'callcenter-managment',
                'hoofdmenu_icon' => 'i-ph-buildings',
            ],
            [
                'hoofdmenu_id' => null,
                'hoofdmenu_naam' => 'project-managment',
                'hoofdmenu_icon' => 'i-ph-projector-screen-chart',
            ],
            [
                'hoofdmenu_id' => null,
                'hoofdmenu_naam' => 'operation-managment',
                'hoofdmenu_icon' => 'i-ph-headset',
            ],
            [
                'hoofdmenu_id' => null,
                'hoofdmenu_naam' => 'report',
                'hoofdmenu_icon' => 'i-ph-chart-pie-slice',
            ],
            [
                'hoofdmenu_id' => null,
                'hoofdmenu_naam' => 'custom-report',
                'hoofdmenu_icon' => 'i-ph-chart-pie-slice',
            ],
            [
                'hoofdmenu_id' => null,
                'hoofdmenu_naam' => 'settings',
                'hoofdmenu_icon' => 'i-ph-gear',
            ],
            [
                'hoofdmenu_id' => null,
                'hoofdmenu_naam' => 'license-managment',
                'hoofdmenu_icon' => 'i-ph-currency-eur',
            ],
        ]);
    }
}
