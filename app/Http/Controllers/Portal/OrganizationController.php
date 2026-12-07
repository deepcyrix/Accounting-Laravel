<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\PortalOrganizationUpdateRequest;
use App\Models\Activity;
use App\Models\Address;
use App\Models\City;
use App\Models\Country;
use App\Models\Currency;
use App\Models\InvoiceEmailSetting;
use App\Models\Organization;
use App\Models\OrgProfile;
use App\Models\Region;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\PermissionRegistrar;

class OrganizationController extends Controller
{
    public function index()
    {
        $organization = auser()->organization;
        $this->authorize('view', $organization, Organization::class);
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $profile = $organization->profile;
        $primaryAddress = $organization->addresses?->where('type', 'primary')->first();
        $hasAddress = $primaryAddress?->exists;

        $currencies = Currency::all();

        $countries = Country::with('regions')
            ->orderBy('name', 'asc')->get();

        $activities = Activity::when($profile, function ($query) use ($profile) {
            $query->where(function ($query) use ($profile) {
                $query->where('subject_type', OrgProfile::class)
                    ->where('subject_id', $profile->id);
            });
        })
            ->when($primaryAddress, function ($query) use ($primaryAddress) {
                $query->orWhere(function ($query) use ($primaryAddress) {
                    $query->where('subject_type', Address::class)
                        ->where('subject_id', $primaryAddress->id);
                });
            })
            ->orWhere(function ($query) use ($organization) {
                $query->where('subject_type', InvoiceEmailSetting::class)
                    ->where('subject_id', $organization->invoiceEmailSetting?->id);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $country = '';
        $regions = [];
        $cities = [];
        if ($primaryAddress) {
            $country = Country::whereName($primaryAddress->country)->first();
            if ($country) {
                $regions = Region::where('country_id', $country->id)->get();
                $regionsArray = $regions->pluck('id')->toArray();
                $cities = City::whereIn('region_id', $regionsArray)->get();
            }
        }

        return view('portal.organization.index', compact(
            'organization',
            'breadcrumbs',
            'profile',
            'currencies',
            'primaryAddress',
            'hasAddress',
            'countries',
            'country',
            'regions',
            'cities',
            'activities'
        ));
    }

    public function refresh()
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('portal.organization.index')
            ->withSuccess('Permissions successfully refreshed!');
    }

    public function manageOrganizations()
    {
        $user = auser();
        $organizations = auser()->organizations()
            ->where('organizations.id', '!=', $user->active_organization_id)
            ->orderBy('name')
            ->get();

        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['name' => 'All Organization'],
        ];

        return view('portal.organization.manage-organizations', compact(
            'user',
            'organizations',
            'breadcrumbs'
        ));
    }

    public function show($cipher)
    {
        $decrypted = decrypt($cipher);
        $organization = Organization::where('code', $decrypted)->firstOrFail();
        $breadcrumbs = [
            ['link' => '/', 'name' => 'Home'],
            ['link' => route('portal.organization.manage-organizations'), 'name' => 'All Organization'],
            ['name' => "$organization->name Profile"],
        ];

        $roles = auser()->getRoleNames();

        return view('portal.organization.show', compact(
            'breadcrumbs',
            'organization',
            'roles',
        ));
    }

    public function activate($cipher)
    {
        $organization = Organization::whereCode(decrypt($cipher))->first();
        setPermissionsTeamId($organization->id);
        $user = auser();
        $user->active_organization_id = $organization->id;
        $user->save();

        return redirect()->route('portal.home')
            ->withSuccess('Successfully switch active organization to '.$organization->name);
    }

    public function update(PortalOrganizationUpdateRequest $request, $organizationId)
    {
        $organization = Organization::find(decrypt($organizationId));
        $this->authorize('update', $organization, Organization::class);

        abort_if(! $organization, 404);
        $this->authorize('update', $organization);

        $address = $organization->addresses->where('type', 'primary')->first();

        try {

            $profileData = [
                'tin' => $request->tin,
                'website' => $request->website,
                'email' => $request->email,
                'telephone' => $request->contact_number,
                'fiscal_year_start' => $this->fiscalYearInput($request),
            ];

            if ($organization->profile) {
                $organization->profile->update($profileData);
            } else {
                $organization->profile()->create($profileData);
                // $organization->profile->storeColumns();
            }

            $invoiceEmailData = [
                'sender_email' => $request->sender_email,
                'sender_name' => $request->sender_name,
                'instruction' => $request->instruction,
                'organization_id' => $organization->id,
            ];

            if ($organization->invoiceEmailSetting) {
                $organization->invoiceEmailSetting->update($invoiceEmailData);
            } else {
                $organization->invoiceEmailSetting()->create($invoiceEmailData);
            }

            $organization->update(['name' => $request->organization_name]);

            if ($request->filled(['line_one', 'city', 'region', 'country', 'zip'])) {
                $addressData = [
                    'line' => $request->line_one,
                    'line2' => $request->line_two,
                    'city' => $request->city,
                    'region' => $request->region,
                    'country' => $request->country,
                    'zip' => $request->zip,
                ];
                if ($address) {
                    $original = $address->getOriginal();
                    $address->update($addressData);
                    $address->updateColumns($original, $organization->id);
                } else {
                    $organization->addresses()->create($addressData);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Error Updating Organization {$e->getMessage()}", [
                'stack' => $e->getTraceAsString(),
            ]);

            return redirect()
                ->route('portal.organization.index')
                ->withDanger(
                    'Organization could not be updated. No changes were made. 
                Please contact your system administrator if the issue continues.'
                );
        }

        return redirect()
            ->route('portal.organization.index')
            ->withSuccess('Organization updated successfully.');
    }

    protected function fiscalYearInput($request): ?string
    {
        $fiscalYearStart = $request->input('fiscal_year_start');

        if (! $fiscalYearStart) {
            return null;
        }

        return Carbon::parse($fiscalYearStart)->format('m-d');
    }
}
