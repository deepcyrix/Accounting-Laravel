<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Models\Inflows\ServiceItem;
use Illuminate\Http\Request;

class ServiceItemController extends Controller
{
    public function destroy($id)
    {
        $si = serviceItem::find($id)->delete();
        return redirect()->route('portal.master-lists.serviceItems')->with('success', 'Successfully deleted service item');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        $serviceItems = ServiceItem::find($bulkids);

        foreach ($serviceItems as $serviceItem) {
            $serviceItem->delete();
        }

        return redirect()->route('portal.master-lists.service-items')
            ->withSuccess('Selected entries have been deleted!');
    }
}
