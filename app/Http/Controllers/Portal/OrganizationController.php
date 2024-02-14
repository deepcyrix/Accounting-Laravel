<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\PortalOrganizationUpdateRequest;
use App\Models\Address;
use App\Models\Currency;
use App\Models\Organization;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrganizationController extends Controller
{
    public function index()
    {
        $organization = auser()->organization;
        $this->authorize('view', $organization, Organization::class);
        $breadcrumbs = [
            ['link' => '/', 'name'=>'Home'],
            ['name' => 'Organization'],
            ['name' => $organization->name],
        ];

        $profile = $organization->profile;
        $primaryAddress = $organization->addresses?->where('type', 'primary')->first();

        $hasAddress = $primaryAddress?->exists;

        $currencies = Currency::all();

        $countries = world_get_countries();
        $regions = $hasAddress ? world_get_states_by_country($primaryAddress->country) : [];
        $cities = $hasAddress ? world_get_city_by_states_and_country($primaryAddress->country, $primaryAddress->region) : [];

        return view('portal.organization.index', compact(
            'organization',
            'breadcrumbs',
            'profile',
            'currencies',
            'primaryAddress',
            'hasAddress',
            'countries',
            'regions',
            'cities'
        ));
    }

    public function refresh()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()->route('portal.organization.index')
            ->withSuccess('Permissions successfully refreshed!');
    }

    public function activate($cipher)
    {
        $organization = Organization::whereCode(decrypt($cipher))->first();
        setPermissionsTeamId($organization->id);
        $user = auser();
        $user->active_organization_id = $organization->id;
        $user->save();

        return redirect()->route('portal.home')
            ->withSuccess('Successfully switch active organization to ' . $organization->name);
    }

    public function update(PortalOrganizationUpdateRequest $request, $org_id)
    {
        $organization = Organization::query()->find(decrypt($org_id));
        $this->authorize('update', $organization, Organization::class);

        abort_if(!$organization, 404);
        $this->authorize('update', $organization);

        $address = $organization->addresses->where('type', 'primary')->first();
        $profile = $organization->profile;
        DB::beginTransaction();
        try {
            if ($request->currency_id) {
                $organization->currency_id = $request->currency_id;
            }

            if ($request->other_currency_id) {
                $organization->other_currency_id = $request->other_currency_id;
            }

            $organization->save();

            if (!$profile) {
                $organization->profile()->create([
                    'tin' => $request->tin,
                    'website' => $request->website,
                    'email' => $request->email,
                    'telephone' => $request->contact_number,
                ]);
            } else {
                $profile->update([
                    'tin' => $request->tin,
                    'website' => $request->website,
                    'email' => $request->email,
                    'telephone' => $request->contact_number,
                ]);
            }
            $organization->update(['name' => $request->organization_name]);
            if ($address) {
                $address->update([
                    'line' => $request->line_one,
                    'line2' => $request->line_two,
                    'city' => $request->city,
                    'region' => $request->region,
                    'country' => $request->country,
                    'zip' => $request->zip,
                ]);
            } else {
                $address = Address::create([
                    'line' => $request->line_one,
                    'line2' => $request->line_two,
                    'city' => $request->city,
                    'region' => $request->region,
                    'country' => $request->country,
                    'zip' => $request->zip,
                ]);
                $organization->addresses()->save($address);
            }

            DB::commit();
        } catch (QueryException $exception) {
            DB::rollBack();
            Log::error($exception->getMessage());

            return redirect()->route('portal.organization.index')->with('danger', $exception->getMessage().'Something went wrong please try again');
        }

        return redirect()->route('portal.organization.index')->withSuccess('Organization updated successfully');
    }

    public function retrieve($uuid)
    {
        $organization = Organization::whereUuid($uuid)->firstOrFail();
        if ($organization->logo) {
            $pathToFile = config('solarflow.primecc_url') . '/storage/' . $organization->logo;

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/maxima-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }

    public function retrieveIcon($uuid)
    {
        $organization = Organization::whereUuid($uuid)->firstOrFail();
        if ($organization->icon_logo) {
            $pathToFile = config('solarflow.primecc_url') . '/storage/' . $organization->icon_logo;

            return response()->download($pathToFile, null, [], null);
        } else {
            $pathToFile = public_path() . '/doi/assets/branding/maxima-icon.png';

            return response()->download($pathToFile, null, [], null);
        }
    }
}
