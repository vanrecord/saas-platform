<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AppointmentSettingController extends Controller
{
    public const KEY = 'appointment_alert_time';

    public function index(): Response
    {
        authorizePermission('setting:appointment_setting:view');

        return Inertia::render('Tenant/Setting/AppointmentSetting/Index', [
            'alertTime' => (int) Setting::get(self::KEY, 2),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        // This permission group has no "edit" key, so saving requires "create".
        authorizePermission('setting:appointment_setting:create');

        $data = $request->validate([
            'alert_time' => ['required', 'integer', 'min:0', 'max:1000'],
        ]);

        Setting::set(self::KEY, $data['alert_time']);

        return redirect()->route('settings.appointment-settings.index')
            ->with('success', 'Appointment setting updated successfully.');
    }
}
