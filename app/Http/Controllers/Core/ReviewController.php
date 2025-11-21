<?php

namespace App\Http\Controllers\Core;

use App\Http\Controllers\Controller;
use App\Http\Requests\Core\ReviewFormRequest;
use App\Models\Core\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(ReviewFormRequest $request, $model, $cipher)
    {

        $organization = auser()->organization;
        $decipher = decrypt($cipher);
        $modelClass = decrypt($model);
        $model = $modelClass::where('code', $decipher)
            ->firstOrFail();
        $user = auser();
        $this->authorize('review', $model);

        DB::beginTransaction();
        try {

            $entry = new Review();

            $entry->organization_id = $organization->id;
            $entry->reviewer_id = $user->id;
            $entry->creator_id = $user->id;

            $entry->decision = $request->decision;
            $entry->description = $request->description;

            $entry->reviewed_at = now();

            $model->reviews()->save($entry);
            DB::commit();
            
            return redirect($request->headers->get('referer'))
                ->withSuccess("Review added");


        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                // ->route('portal.journal-entries.documentIndex', [
                //     'model' => encrypt($modelClass),
                //     'id' => $cipher
                // ])
                ->back()
                ->withDanger('Something went wrong. Please try again. '.$e->getMessage());
        }

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ReviewFormRequest $request, $model, $cipher)
    {

    }
}
