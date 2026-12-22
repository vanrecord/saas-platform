<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CurrencySettingController extends Controller
{
    /**
     * Display the currency (exchange rate) settings page.
     */
    public function index(): Response
    {
        authorizePermission('setting:currency:view');

        return Inertia::render('Tenant/Setting/Currency/Index', [
            'exchangeRate' => Setting::get('exchange_rate', 4000),
        ]);
    }

    /**
     * Save the exchange rate (1 USD = X Riel).
     */
    public function update(Request $request): RedirectResponse
    {
        authorizePermission('setting:currency:edit');

        $data = $request->validate([
            'exchange_rate' => ['required', 'numeric', 'min:1', 'max:1000000'],
        ]);

        Setting::set('exchange_rate', $data['exchange_rate']);

        return redirect()->route('settings.currency.index')
            ->with('success', 'Currency updated successfully.');
    }
}
