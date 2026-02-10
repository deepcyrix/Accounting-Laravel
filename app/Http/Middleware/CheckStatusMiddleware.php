<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckStatusMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        //$modelName = ucfirst($request->route()->parameter('model'));
        $id = $request->route('code'); // get the ID of the record being edited from the URL

        $record = \App\Models\Inflows\Invoice::whereCode(decrypt($id))->first(); // find the record by its ID

        $editableStatuses = ['Draft', 'For Review', 'For Approval'];
        if (
            ! in_array($record->currentStatus()->name, $editableStatuses)
        ) {
            return redirect()->back()->withDanger('Cannot edit that record.');
        }

        return $next($request);
    }
}
