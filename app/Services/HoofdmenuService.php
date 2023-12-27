<?php

namespace App\Services;

use App\Models\Hoofdmenu;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

class HoofdmenuService
{
    public static function setValues()
    {
        return Cache::put('sidebar', Hoofdmenu::with(['Menus' => function ($query) {
            $query->select('menu_id', 'hoofdmenu_id', 'route', 'bc_only')
                ->with('MenuRechten:rechten_id,type_id');
        }])->get());
    }

    public static function getValues()
    {
        if (Cache::has('sidebar')) {
            return Cache::get('sidebar');
        }
        HoofdmenuService::setValues();

        return Cache::get('sidebar');
    }

    public static function sidebar()
    {
        $all = false;
        $bc_only = false;
        if (Auth::user()->isSuperAdmin()) {
            $all = true;
            $bc_only = true;
        } elseif (Auth::user()->isAdmin()) {
            $all = true;
        }

        $hoofdmenus = HoofdmenuService::getValues();
        $hCount = count($hoofdmenus);
        $hc = 0;

        $newHoofdmenus = [];
        do {
            $hm = $hoofdmenus[$hc];
            $mCount = count($hm->Menus);
            $mc = 0;
            if ($mCount !== 0) {
                do {
                    $m = $hm->Menus[$mc];

                    if ($m->MenuRechten->where('type_id', Auth::user()->type)->count() !== 0 || Auth::user()->isAdmin()) {
                        if (Route::has($m->route)) {
                            if (! isset($newHoofdmenus[$hc])) {
                                unset($hm->Menus[$mc]);
                                $hm->hoofdmenu_naam = __($hm->hoofdmenu_naam);
                                $newHoofdmenus[$hc] = $hm;
                                $newHoofdmenus[$hc]['items'] = collect();

                            }
                            unset($m->MenuRechten);
                            $m->menu_naam = __($m->route);
                            $newHoofdmenus[$hc]['items']->push($m);
                        }
                    }
                    $mc++;
                } while ($mCount > $mc);
            }
            $hc++;
        } while ($hCount > $hc);

        return $newHoofdmenus;
    }
}
