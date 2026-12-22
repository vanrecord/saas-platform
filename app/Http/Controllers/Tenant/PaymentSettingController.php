<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PaymentSettingController extends Controller
{
    public const KEY = 'refund_period_days';

    public function index(): Response
    {
        authorizePermission('setting:payment_setting:view');

        $value = Setting::get(self::KEY, '');

        return Inertia::render('Tenant/Setting/PaymentSetting/Index', [
            'refundPeriod' => ($value === '' || $value === null) ? '' : (int) $value,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        // This permission group has no "edit" key, so saving requires "create".
        authorizePermission('setting:payment_setting:create');

        $data = $request->validate([
            'refund_period' => ['required', 'integer', 'min:0', 'max:3650'],
        ]);

        Setting::set(self::KEY, $data['refund_period']);

        return redirect()->route('settings.payment-settings.index')
            ->with('success', 'Payment setting updated successfully.');
    }
}
