<?php
namespace App\Services;

use Illuminate\Support\Facades\App;

class personalizationService {

    static function default() {
        return json_encode([
            'locale' => App::getFallbackLocale(),
        ]);
    }
    
    static function update($value) {
        $session = session('personalization');
        $session->value = $value;
        $session->save();
    }
}
