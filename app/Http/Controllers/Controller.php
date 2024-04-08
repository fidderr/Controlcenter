<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use App\Services\AlertService;
use App\Services\PersonalizationService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function personalization(Request $request)
    {
        $session = session('personalization');

        $personalization = json_decode($session->value);

        if ($request->has('personalization')) {
            $updates = $request->input('personalization');

            foreach ($updates as $key => $update) {
                $personalization->$key = $update;
            }

            $value = json_encode($personalization);
            PersonalizationService::update($value);
        }
    }
}
