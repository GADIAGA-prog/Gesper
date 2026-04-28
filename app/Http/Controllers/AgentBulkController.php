<?php

namespace App\Http\Controllers;

use App\Models\Agent;
use Illuminate\Http\Request;

class AgentBulkController extends Controller
{
    public function delete(Request $request)
    {
        $ids = $request->input('agent_ids', []);

        if (! empty($ids)) {
            Agent::whereIn('id', $ids)->delete();
        }

        return redirect()->route('base-definitive.index')
            ->with('success', 'Suppression effectuee.');
    }
}
