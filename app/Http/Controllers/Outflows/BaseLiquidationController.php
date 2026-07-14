<?php

namespace App\Http\Controllers\Outflows;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\MediaFile;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\ProjectLiquidation;
use App\Models\StatusFlag;
use App\Notifications\StatusChangedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BaseLiquidationController extends Controller
{
    protected $moduleClass;

    protected $subModuleClass;

    protected $kbModulePlural;

    protected $ucModulePlural;

    protected $ucModuleSingle;

    protected function setModuleName($kbModulePlural)
    {
        $subModuleMap = [
            'cash-advances' => Liquidation::class,
            'project-cash-advances' => ProjectLiquidation::class,
        ];

        $classPrefix = 'App\Models\Outflows\\';
        $this->kbModulePlural = $kbModulePlural;
        $this->moduleClass = $classPrefix.kebabToPascal($this->kbModulePlural);
        $this->subModuleClass = $subModuleMap[$this->kbModulePlural];
        $this->ucModulePlural = ucwords(kebabToWords($this->kbModulePlural));
        $this->ucModuleSingle = singularize($this->ucModulePlural);
    }

    private function getReturnPath($redirect, $isView = false)
    {
        $userside = userside();
        $moduleGroup = $isView ? "outflows.$this->kbModulePlural" : $this->kbModulePlural;

        return "$userside.$moduleGroup.$redirect";
    }

    private function getOrganization()
    {
        return auser()->organization;
    }

    private function getCashAdvanceField()
    {
        return kebabToSnake($this->kbModulePlural).'_id';
    }

    public function index()
    {
        return view($this->getReturnPath('index', 1));
    }


    public function retrieve($uuid)
    {
        $lq = $this->moduleClass::whereUuid($uuid)->firstOrFail();
        if ($lq->attachment != null) {
            $pathToFile = storage_path('app/attachments'.$lq->attachment);

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path().'/doi/assets/branding/maxima-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function submit(Request $request, $cashAdvance)
    {
        $advanceEntry = $this->moduleClass::organizationWide()
            ->where('id',decrypt($cashAdvance))
            ->withSum('liquidations as total_actual_amount', 'actual_amt')
            ->first();

        // $liquidations = $advanceEntry->liquidations;
        if ($advanceEntry->total_actual_amount <= 0) {
            return redirect()
                ->route($this->getReturnPath('liquidize'), encrypt($advanceEntry->code))
                ->withDanger("Invalid. Total actual amount cannot be zero or negative");
        }

        $advanceEntry->actual_amt = $advanceEntry->total_actual_amount;
        if ($advanceEntry->budget_amt > $advanceEntry->total_actual_amount) {
            $advanceEntry->variance = 'under';
        } else {
            $advanceEntry->variance = 'over';
        }
        $advanceEntry->variance_value = floatval($advanceEntry->budget_amt) - floatval($advanceEntry->total_actual_amount);
        // $advanceEntry->status = 'liquidated';
        $advanceEntry->save();
        $request->merge([
            'status' => 'liquidated'
        ]);
        if ($advanceEntry->latestStatus->name !== 'liquidated') {
            $this->setFlags($advanceEntry, $request, '', date('Y-m-d H:i:s'));
        }

        tracelog($advanceEntry, 'attached with liquidations');
        Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));

        return redirect()
            ->route($this->getReturnPath('show'), encrypt($advanceEntry->code))
            ->withSuccess("$this->ucModuleSingle form successfully associated.");
    }

    private function setFlags($module, $request, $action, $date = null)
    {
        if ($request->status == 'liquidated') {
            $status = new StatusFlag([
                'name' => 'liquidated',
                'date' => $date,
                'remarks' => "$this->ucModuleSingle liquidated $action",
            ]);
            $module->statusFlags()->save($status);
            // tracelog($module, "draft $action");
        }
    }
}
