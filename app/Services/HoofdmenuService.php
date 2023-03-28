<?php
namespace App\Services;

use App\Models\Hoofdmenu;
use Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;
use App\Models\Menu;

class HoofdmenuService {

    static function setValues() {
        return Cache::put('sidebar', Hoofdmenu::with(['Menus' => function($query) {
            $query->select('menu_id', 'route', 'bc_only', 'hoofdmenu_id', 'menu_naam_web')
            ->with('MenuRechten:rechten_id,type_id');
        }])->get());
    }

    static function getValues() {
        if (Cache::has('sidebar')) {
            return Cache::get('sidebar');
        }
        HoofdmenuService::setValues();
        return Cache::get('sidebar');
    }

    static function sidebar() {
        $all = false;
        $bc_only = false;
        if(Auth::user()->isSuperAdmin()) {
            $all = true;
            $bc_only = true;
        }
        else if(Auth::user()->isAdmin()) {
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

                    if($m->MenuRechten->where('type_id',Auth::user()->type)->count() !== 0 || Auth::user()->isAdmin()) {
                        if(Route::has($m->route)) {
                            if(!isset($newHoofdmenus[$hc])) {
                                // unset($hm->Menus);
                                $hm->hoofdmenu_naam = __($hm->hoofdmenu_naam);
                                $newHoofdmenus[$hc] = $hm;
                                $newHoofdmenus[$hc]['items'] = collect();

                            }
                            // unset($m->MenuRechten);
                            // $m->menu_naam_web = __($hm->menu_naam_web);
                            $newHoofdmenus[$hc]['items']->push($m);
                        }
                    }
                    ++$mc;
                } while ($mCount > $mc);
            }
            ++$hc;
          } while ($hCount > $hc);

        return $newHoofdmenus;
    }

}
