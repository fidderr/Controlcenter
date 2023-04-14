<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use App\Services\personalizationService;
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function language(Request $request) {
        $session = session('personalization');

        $personalization = json_decode($session->value);
        $personalization->locale = $request->input('language');

        $value = json_encode($personalization);

        personalizationService::update($value);

        return redirect()->back();
    }
}
