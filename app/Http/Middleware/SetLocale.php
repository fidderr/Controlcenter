<?php namespace App\Http\Middleware;

use App\Services\personalizationService;
use Closure;
use Illuminate\Support\Facades\App;

class SetLocale {

    public function handle($request, Closure $next)
    {
        $locale = App::getFallbackLocale();
        $session = session('personalization');

        if($session === null || auth()->id() === null) {
            return $next($request); 
        }

        $personalization = json_decode($session->value);

        if(isset($personalization->locale)) {
            $locale = $personalization->locale;
        }
        else {
            $personalization->locale = $locale;
            $value = json_encode($personalization);
            personalizationService::update($value);
        }

        App::setLocale($locale);
        return $next($request);
    }

}
