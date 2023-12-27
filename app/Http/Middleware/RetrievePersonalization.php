<?php

namespace App\Http\Middleware;

use App\Models\Personalization;
use App\Services\PersonalizationService;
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
                PersonalizationService::update(PersonalizationService::default());
            }

            return $next($request);
        }

        $personalization = Personalization::where('agent_id', auth()->id())->first();

        if ($personalization === null) {
            $personalization = Personalization::create(['agent_id' => auth()->id(), 'value' => PersonalizationService::default()]);
        }

        session()->put('personalization', $personalization);

        if (json_decode($personalization->value) === null) {
            PersonalizationService::update(PersonalizationService::default());
        }

        return $next($request);
    }
}
