<?php

namespace App\Models;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Karmendra\LaravelAgentDetector\AgentDetector;

class Device extends Model
{
    protected $fillable = ['session_id', 'name', 'os', 'ip_address', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function createFromRequest(Request $request)
    {
        $userAgent = $request->userAgent();
        $existingDevice = self::where('name', $userAgent)->first();

        if ($existingDevice) {
            return $existingDevice;
        }

        $ad = new AgentDetector($userAgent);

        $device = new self();
        $device->session_id = session()->getId();
        $device->name = $ad->device();
        $device->os = $ad->platform();
        $device->ip_address = $request->ip();
        $device->user_id = auth()->id();
        $device->save();

        return $device;
    }

    public function getDeviceInfoAttribute()
    {
        $ad = new AgentDetector($this->name);
        $name = $ad->deviceBrand() . '(' . $this->ip_address . ')' . $ad->deviceModel() . ' ' . $ad->platform() . ' ' . $ad->platformVersion() . ' ' . $ad->browser() . ' ' . $ad->browserVersion();
        return $name;
    }
}
