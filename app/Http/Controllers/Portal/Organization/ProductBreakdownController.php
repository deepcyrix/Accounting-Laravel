<?php

namespace App\Http\Controllers\Portal\Organization;

use App\Http\Controllers\Controller;
use App\Http\Requests\BulkActionsRequest;
use App\Models\Inflows\ProductItem;
// use App\Http\Requests\Masterlist\ProductBreakdownStoreRequest;
// use App\Http\Requests\Masterlist\ProductBreakdownUpdateRequest;
use App\Models\Inflows\ProductItemBreakdown;
use Illuminate\Http\Request;

class ProductBreakdownController extends Controller
{
    public function store(Request $request)
    {
        $count = count($request->product_breakdown_group);
        for ($i = 0; $i < $count; $i++) {
            $productBreakdown = new ProductItemBreakdown();
            $productBreakdown->product_item_id = $request->product_item_id;
            $productBreakdown->description = $request->product_breakdown_group[$i]['description'];
            $productBreakdown->qty = $request->product_breakdown_group[$i]['qty'];
            $productBreakdown->save();
        }

        return redirect()
            ->route('portal.projects.show', $request->project_cipher)
            ->withSuccess('Product Item Breakdowns saved successfully!');
    }

    public function edit($id)
    {
        $productBreakdown = ProductItemBreakdown::find($id);

        return response()->json($productBreakdown);
    }

    public function update(ProductItemUpdateRequest $request, $id)
    {
        $productItem = ProductItem::find($id);
        if (! $productItem) {
            return redirect()
                ->route('portal.master-lists.product-items')
                ->withDanger('Product Item not found!');
        }

        $productItem->organization_id = auser()->active_organization_id;
        $productItem->name = $request->name;
        $productItem->description = $request->description;
        $productItem->unit = $request->unit;
        $productItem->duration = $request->duration;
        $productItem->amount = $request->amount;
        $productItem->kind = $request->kind;
        $productItem->vat_type = $request->vat_type;
        $productItem->modified_by = auser()->id;
        $productItem->category = $request->project_id ? 'project' : 'product';
        $productItem->save();

        return redirect()
            ->route('portal.master-lists.product-items')
            ->withSuccess('Product Item updated successfully!');
    }

    public function destroy($id)
    {
        $si = ProductItem::findOrFail($id)->delete();

        return redirect()->route('portal.master-lists.product-items')
            ->with('success', 'Successfully deleted product item');
    }

    public function batchDelete(BulkActionsRequest $request)
    {
        $bulkids = explode(',', $request->bulkids);
        $productItems = ProductItem::find($bulkids);

        foreach ($productItems as $productItem) {
            $productItem->delete();
        }

        return redirect()->route('portal.master-lists.product-items')
            ->withSuccess('Selected entries have been deleted!');
    }
}
