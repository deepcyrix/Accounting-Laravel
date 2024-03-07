<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjectTermStoreRequest;
use App\Http\Requests\ProjectTermUpdateRequest;
use App\Models\Inflows\ContractTerm;
use App\Models\Project;
use Illuminate\Http\Request;

class ContractTermController extends Controller
{
    public function fetch()
    {
    }

    public function store(ProjectTermStoreRequest $request)
    {
        $project = Project::whereCode(decrypt($request->project_cipher))->first();
        if (!$project) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger('Invalid Project');
        }

        $terms = ContractTerm::where('project_id', $project->id)->get();
        $totalPercent = 0;
        if ($terms?->count() > 0) {
            foreach ($terms as $term) {
                $totalPercent += $term->percentage;
            }
        }
        $totalAll = $totalPercent + $request->percentage;
        if ($totalPercent > 100) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger('Cannot add terms for this project...' . $totalPercent);
        }

        if ($totalAll > 100) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger('Total Project Percentage should not exceed 100%..' . $totalAll);
        }

        $term = ContractTerm::create([
            'project_id' => $project->id,
            'target_date' => $request->target_date,
            'percentage' => $request->percentage,
            'amount' => $request->amount,
            'remarks' => $request->remarks,
            'term' => $request->term,
        ]);

        createMoneyable($term);

        return redirect()
            ->route('portal.projects.show', $request->project_cipher)
            ->withSuccess('Contract term saved successfully!');
    }

    public function edit($id)
    {
        $term = ContractTerm::find($id);

        return response()->json($term);
    }

    public function update(ProjectTermUpdateRequest $request, $id)
    {
        $project = Project::whereCode(decrypt($request->project_cipher))->first();
        if (!$project) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger('Invalid Project');
        }

        $terms = ContractTerm::where('project_id', $project->id)->where('id', '!=', $id)->get();
        $totalPercent = 0;
        if ($terms?->count() > 0) {
            foreach ($terms as $term) {
                $totalPercent += $term->percentage;
            }
        }
        $totalAll = $totalPercent + $request->percentage;
        if ($totalPercent > 100) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger('Cannot add terms for this project...' . $totalPercent);
        }

        if ($totalAll > 100) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger('Total Project Percentage should not exceed 100%..' . $totalAll);
        }

        $term = ContractTerm::find($id);
        $term->target_date = $request->target_date;
        $term->percentage = $request->percentage;
        $term->amount = $request->amount;
        $term->remarks = $request->remarks;
        $term->term = $request->term;
        $term->save();

        return redirect()
            ->route('portal.projects.show', $request->project_cipher)
            ->withSuccess('Contract term updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $term = ContractTerm::findOrFail($id);
        // $this->authorize('delete', $term);
        $term->delete();

        return redirect()
            ->back()
            ->withSuccess('Contract term deleted successfully!');
    }
}
