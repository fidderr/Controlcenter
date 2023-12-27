<?php

namespace App\Http\Middleware;

use App\Models\Personalization;
use App\Services\personalizationService;
use Closure;

class RetrievePersonalization
{
    public function handle($request, Closure $next)
    {
        $session = session('personalization');

        if (auth()->id() === null) {
            return $next($request);
        }

        if ($session !== null) {
            if (json_decode($session->value) === null) {
                personalizationService::update(personalizationService::default());
            }

            return $next($request);
        }

        $personalization = Personalization::where('agent_id', auth()->id())->first();

        if ($personalization === null) {
            $personalization = Personalization::create(['agent_id' => auth()->id(), 'value' => personalizationService::default()]);
        }

        session()->put('personalization', $personalization);

        if (json_decode($personalization->value) === null) {
            personalizationService::update(personalizationService::default());
        }

        return $next($request);
    }
}
