<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Models\Inflows\ContractTerm;
use App\Http\Requests\ProjectTermStoreRequest;
use App\Http\Requests\ProjectTermUpdateRequest;
use App\Models\Project;
use Illuminate\Http\Request;

class ContractTermController extends Controller
{
    public function fetch()
    {

    }

    public function store(ProjectTermStoreRequest $request)
    {
        $project = Project::whereCode(vaultout($request->project_cipher))->first();
        if (!$project) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger('Invalid Project');
        }

        $amount = floatval($request->percentage) / 100;
        $amountGiven = floatval($amount) * floatval($project->amount);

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
            'percentage' => $request->percentage,
            'amount' => $amountGiven,
            'description' => $request->description,
            'demands' => $request->demands,
            'label' => $request->label,
        ]);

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
        $project = Project::whereCode(vaultout($request->project_cipher))->first();
        if (!$project) {
            return redirect()
                ->route('portal.projects.show', $request->project_cipher)
                ->withDanger('Invalid Project');
        }

        $amount = floatval($request->percentage) / 100;
        $amountGiven = floatval($amount) * floatval($project->amount);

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

        $term = ContractTerm::find($id);
        $term->percentage = $request->percentage;
        $term->amount = $amountGiven;
        $term->description = $request->description;
        $term->demands = $request->demands;
        $term->save();

        return redirect()
            ->route('portal.projects.show', $request->project_cipher)
            ->withSuccess('Contract term updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $term = ContractTerm::find($id);
        // $this->authorize('delete', $term);
        $term->delete();

        return redirect()
            ->back()
            ->withSuccess('Contract term deleted successfully!');
    }
}
