<?php
namespace App\Services;

use App\Models\Hoofdmenu;
use Auth;

class HoofdmenuService {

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

        $menuItems = Hoofdmenu::
        whereHas(
            'Menus', function ($query) use ($bc_only, $all) {
                $query->when(!$bc_only, function($query) {
                    $query->where('bc_only','=','0');
                });
                $query->whereNotIn('menu.hoofdmenu_id',[-1,''])
                ->select('hoofdmenu_id','menu_id','volgnr','route','bc_only','menu_naam_web')
                ->when(!$all, function($query) {
                    $query->whereHas('MenuRechten', function ($query){
                        $query->select('rechten_id')->where('menu_rechten.type_id','=', Auth::user()->type)
                        ->where('verborgen','!=','1');
                   });
                });
            }
        )
        ->with([
            'Menus' => function ($query) use ($bc_only, $all) {
                $query->when(!$bc_only, function($query) {
                    $query->where('bc_only','=','0');
                });
                $query->whereNotIn('menu.hoofdmenu_id',[-1,''])
                ->select('hoofdmenu_id','menu_id','volgnr','route','bc_only','menu_naam_web')
                ->when(!$all, function($query) {
                    $query->whereHas('MenuRechten', function ($query) {
                        $query->select('rechten_id')->where('menu_rechten.type_id','=', Auth::user()->type)
                        ->where('verborgen','!=','1');
                   })
                   ->with([
                       'MenuRecht' => function($query) {
                           $query->select('*')
                           ->where('menu_rechten.type_id','=', Auth::user()->type)
                           ->where('verborgen','!=','1')
                           ->select('menu_id','bewerken','alleen_lezen','verborgen');
                       }
                   ]);
                });
            }
        ])
        ->get()
        ->sortBy(function ($item,$key) {
            // $item->hoofdmenu_naam = __('sidebar.'.$item->hoofdmenu_naam);
            $item->Menus->map(function($item) {
                // $item->menu_naam_web = __('sidebar.'.$item->menu_naam_web);
            });
            return $item;
        })
        ->transform(function ($item) {
            $item->Menus = $item->Menus->sortBy('menu_naam_web', SORT_NATURAL|SORT_FLAG_CASE)->values();
            return $item;
        })
        ->sortBy('hoofdmenu_volgnr', SORT_NATURAL|SORT_FLAG_CASE);

         return $menuItems;
    }

}
