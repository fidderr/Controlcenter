<?php

namespace App\Services;

use Illuminate\Support\Facades\App;

class PersonalizationService
{
    public static function default()
    {
        return json_encode([
            'locale' => App::getFallbackLocale(),
        ]);
    }

    public static function update($value)
    {
        $session = session('personalization');
        $session->value = $value;
        $session->save();
    }
}
