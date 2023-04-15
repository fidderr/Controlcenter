<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use App\Services\personalizationService;
use Debugbar;
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function personalization(Request $request) {
        $session = session('personalization');

        $personalization = json_decode($session->value);

        if($request->has('personalization')) {
            $updates = $request->input('personalization');

            foreach ($updates as $key => $update) {
                $personalization->$key = $update;
            }

            $value = json_encode($personalization);
            personalizationService::update($value);
        }
    }
}
