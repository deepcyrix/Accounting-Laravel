<?php

namespace App\Http\Controllers\Inflows;

use App\Http\Controllers\Controller;
use App\Models\Inflows\Arc;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArcController extends Controller
{
    public function store(Request $request, $id)
    {
        $request->validate([
            'expected_date' => 'required|date',
            'remarks' => 'nullable|string|min:3',
        ]);

        $arc = Arc::where('project_id', $id)->first();
        if($arc) {
            $arc->expected_date = $request->expected_date;
            $arc->remarks = $request->remarks;
            $arc->save();
        } else {
            $arc = Arc::create([
                'organization_id' => auser()->active_organization_id,
                'project_id' => $id,
                'expected_date' => $request->expected_date,
                'remarks' => $request->remarks,
            ]);
        }

        return redirect()
            ->route('portal.arc-reports.index')
            ->withSuccess("Updated customer's project arc..");
    }
}
