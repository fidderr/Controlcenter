<?php

namespace App\Http\Controllers\AgentManagment;

use App\Http\Controllers\Controller as Controller;
use Illuminate\Http\Request;

use App\Models\Agent;

class AgentsController extends Controller
{
    public function index(Request $request)
    {
        $validatedData = $request->validate([
            'countPerPage' => 'required|integer',
            'currentSort' => 'required',
        ]);

        $count = $validatedData['countPerPage'];
        $currentSort = $validatedData['currentSort'];

        $data = Agent::select('agent_id', 'naam', 'login')
            ->when(
                $currentSort['index'] !== null && in_array($currentSort['direction'], ['asc', 'desc']),
                function ($query) use ($currentSort) {
                    $query->orderBy($currentSort['index'], $currentSort['direction']);
                }
            )
            ->paginate($count);

        return response()->json($data);
    }
}
