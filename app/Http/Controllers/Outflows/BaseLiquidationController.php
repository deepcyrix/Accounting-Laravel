<?php

namespace App\Http\Controllers\Outflows;

use App\Http\Controllers\Controller;
use App\Http\Requests\Advances\LiquidationStoreRequest;
use App\Http\Requests\Advances\LiquidationUpdateRequest;
use App\Models\Activity;
use App\Models\MediaFile;
use App\Models\Outflows\Liquidation;
use App\Models\Outflows\ProjectLiquidation;
use App\Notifications\StatusChangedNotification;
use Illuminate\Support\Facades\Notification;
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

    public function store(LiquidationStoreRequest $request)
    {
        $organization = $this->getOrganization();
        $advanceEntry = $this->moduleClass::organizationWide()
            ->whereCode($request->ca_code)->first();
        $advanceEntry->actual_amt = floatval($request->ca_actual_amt);
        if ($advanceEntry->budget_amt > $request->ca_actual_amt) {
            $advanceEntry->variance = 'under';
        } else {
            $advanceEntry->variance = 'over';
        }
        $advanceEntry->variance_value = floatval($advanceEntry->budget_amt) - floatval($request->ca_actual_amt);
        // $advanceEntry->status = 'liquidated';
        $advanceEntry->save();

        $advanceField = $this->getCashAdvanceField();
        $count = count($request->lq_item_group);
        
        foreach($request->lq_item_group as $key => $item) {

            $lq = new $this->subModuleClass();
            $lq->$advanceField = $advanceEntry->id;
            $lq->organization_id = $organization->id;

            $budget_amt = $item['lq_budget_amt'];
            $actual_amt = $item['lq_actual_amt'];

            $lq->budget_item = $item['lq_budget_item'];
            $lq->budget_amt = $budget_amt;
            $lq->purpose = $item['lq_purpose'];
            $lq->supplier = $item['lq_supplier'];
            $lq->date = $item['lq_date'];
            $lq->ref_no = $item['lq_ref'];
            $lq->actual_amt = $actual_amt;

            if ($budget_amt > $actual_amt) {
                $lq->variance = 'under';
            } else {
                $lq->variance = 'over';
            }
            $lq->variance_value = floatval($budget_amt) - floatval($actual_amt);
            $lq->save();

            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($advanceEntry->code);
            $strFile = 'lq_item_group.'.$key.'.lq_attachment';
            if ($request->has($strFile)) {
                if ($request->hasFile($strFile)) {
                    foreach ($lq->attachments()->whereType('sf')->get() as $lqsf) {
                        if ($lqsf && sftpFileExists($lqsf->attachment)) {
                            $lqsf->delete();
                            deleteSftpFile($lqsf->attachment);
                        }
                    }

                    $file = request()->file($strFile);
                    $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                    $filename = obfuscate($advanceEntry->organization->code)."/$this->kbModulePlural/$obfusedEntryCode/sf/".$basicName;
                    $path = $filename;
                    storeSftpFile($path, $file);

                    $media = new MediaFile([
                        'name' => $basicName,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'sf',
                        'creator_id' => auser()->id,
                    ]);
                    $lq->attachments()->save($media);
                }
            }
        }
        // if ($advanceEntry->variance_value == 0) {
            $advanceEntry->status = 'liquidated';
            $advanceEntry->save();
        // }
        tracelog($advanceEntry, 'attached with liquidations');
        Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));

        return redirect()
            ->route($this->getReturnPath('show'), encrypt($request->ca_code))
            ->withSuccess("$this->ucModuleSingle form successfully associated.");
    }

    public function edit($cipher)
    {

        $organization = $this->getOrganization();
        $advanceEntry = $this->moduleClass::whereCode(decrypt($cipher))->firstOrFail();


        if ($advanceEntry && $advanceEntry->organization_id == auser()->active_organization_id) {
            if ($advanceEntry->status != 'liquidated') {
                return redirect()
                    ->route($this->getReturnPath('index'))
                    ->withDanger("Invalid $this->ucModuleSingle access..");
            }
            $breadcrumbs = [
                ['link' => '/', 'name' => 'Home'],
                ['name' => 'Documents'],
                ['link' => route($this->getReturnPath('index')), 'name' => $this->ucModulePlural],
                ['link' => route($this->getReturnPath('show'), $cipher), 'name' => "$this->ucModuleSingle Details"],
                ['name' => "Attach Liquidation Form for $advanceEntry->code"],
            ];

            $activities = Activity::where('subject_type', $this->moduleClass)
                ->where('subject_id', $advanceEntry->id)->get();

            $liquidations = $advanceEntry->liquidations;

            return view(
                $this->getReturnPath('liquidize-edit', 1),
                compact(
                        'breadcrumbs', 
                        'activities', 
                        'organization', 
                        'advanceEntry',
                        'liquidations'
                    )
            );
        } else {
            return redirect()
                ->route($this->getReturnPath('index'))
                ->withDanger("Invalid $this->ucModuleSingle entry..");
        }
    }

    public function update(LiquidationUpdateRequest $request, $cipher)
    {
        $organization = $this->getOrganization();
        $advanceEntry = $this->moduleClass::organizationWide()
            ->whereCode(decrypt($cipher))->firstOrFail();
        $advanceEntry->actual_amt = floatval($request->ca_actual_amt);
        if ($advanceEntry->budget_amt > $request->ca_actual_amt) {
            $advanceEntry->variance = 'under';
        } else {
            $advanceEntry->variance = 'over';
        }
        $advanceEntry->variance_value = floatval($advanceEntry->budget_amt) - floatval($request->ca_actual_amt);
        // $advanceEntry->status = 'liquidated';
        $advanceEntry->save();

        $advanceField = $this->getCashAdvanceField();
        $count = count($request->lq_item_group);

        foreach($request->lq_item_group as $key => $item) {

            if ($request->has('lq_item_group.'.$key.'.lq_id')) {
                $lq_id = $request->lq_item_group[$key]['lq_id'];
                $lq = $this->subModuleClass::find($lq_id);
            } else {
                $lq = new $this->subModuleClass();
                $lq->$advanceField = $advanceEntry->id;
                $lq->organization_id = $organization->id;
            }

            $budget_amt = $item['lq_budget_amt'];
            $actual_amt = $item['lq_actual_amt'];

            $lq->budget_item = $item['lq_budget_item'];
            $lq->budget_amt = $budget_amt;
            $lq->purpose = $item['lq_purpose'];
            $lq->supplier = $item['lq_supplier'];
            $lq->date = $item['lq_date'];
            $lq->ref_no = $item['lq_ref'];
            $lq->actual_amt = $actual_amt;

            if ($budget_amt > $actual_amt) {
                $lq->variance = 'under';
            } else {
                $lq->variance = 'over';
            }
            $lq->variance_value = floatval($budget_amt) - floatval($actual_amt);
            $lq->save();

            $uuid = Str::uuid();
            $obfusedEntryCode = obfuscate($advanceEntry->code);
            $strFile = 'lq_item_group.'.$key.'.lq_attachment';
            if ($request->has($strFile)) {
                if ($request->hasFile($strFile)) {
                    foreach ($lq->attachments()->whereType('sf')->get() as $lqsf) {
                        if ($lqsf && sftpFileExists($lqsf->attachment)) {
                            $lqsf->delete();
                            deleteSftpFile($lqsf->attachment);
                        }
                    }

                    $file = request()->file($strFile);
                    $basicName = filePrefix($uuid).$file->getClientOriginalExtension();
                    $filename = obfuscate($advanceEntry->organization->code)."/$this->kbModulePlural/$obfusedEntryCode/sf/".$basicName;
                    $path = $filename;
                    storeSftpFile($path, $file);

                    $media = new MediaFile([
                        'name' => $basicName,
                        'uuid' => $uuid,
                        'attachment' => $path,
                        'type' => 'sf',
                        'creator_id' => auser()->id,
                    ]);
                    $lq->attachments()->save($media);
                }
            }
        }
        // if ($advanceEntry->variance_value == 0) {
            $advanceEntry->status = 'liquidated';
            $advanceEntry->save();
        // }
        tracelog($advanceEntry, 'updated attached liquidations');
        Notification::send($advanceEntry->creator, new StatusChangedNotification($advanceEntry));

        return redirect()
            ->route($this->getReturnPath('show'), encrypt($request->ca_code))
            ->withSuccess("$this->ucModuleSingle form successfully associated.");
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
}
