<?php

namespace App\Http\Controllers;

use App\Services\PersonalizationService;
use App\Services\AlertService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use App\Models\Agent;
use Illuminate\Validation\ValidationException;
use Debugbar;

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

    public function table(Request $request)
    {
        $validatedData = $request->validate([
            'countPerPage' => 'required|integer',
            'currentSort' => 'required',
        ]);

        $count = $validatedData['countPerPage'];
        $currentSort = $validatedData['currentSort'];

        $data = Agent::
        select('agent_id', 'naam', 'login')
        ->when(
            $currentSort['index'] !== null && in_array($currentSort['direction'], ['asc', 'desc']),
            function ($query) use ($currentSort) {
                $query->orderBy($currentSort['index'], $currentSort['direction']);
            }
        )
        ->paginate($count);

        // AlertService::create('error', __('generic_error'));
        // AlertService::create('warning', __('generic_error'));
        // AlertService::create('info', __('generic_error'));
        // AlertService::create('success', __('generic_error'));
        // return response()->json(AlertService::get(), 403);

        return response()->json($data);
    }

}
