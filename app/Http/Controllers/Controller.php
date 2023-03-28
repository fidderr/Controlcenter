<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use App\Services\HoofdmenuService;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function language(Request $request) {
        session(['language' => $request->input('language')]);
        return redirect()->back();
    }

    public function sidebar() {
        return HoofdmenuService::sidebar();
    }
}
