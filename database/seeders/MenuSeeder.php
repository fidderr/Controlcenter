<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::insert([
            [
                'menu_id'=>NULL,
                'hoofdmenu_id'=>'1',
                'route'=>'dashboard',
                'bc_only'=>'0'
            ],
            [
                'menu_id'=>NULL,
                'hoofdmenu_id'=>'2',
                'route'=>'agents',
                'bc_only'=>'0'
            ],
            [
                'menu_id'=>NULL,
                'hoofdmenu_id'=>'2',
                'route'=>'agentstatus',
                'bc_only'=>'0'
            ]
        ]);

    }
}
