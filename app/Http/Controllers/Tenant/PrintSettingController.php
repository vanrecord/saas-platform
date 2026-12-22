<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PrintSettingController extends Controller
{
    private const PREFIX = 'print_';

    private const MARGINS = [
        'prescription', 'invoice', 'application_form', 'appointment', 'quote', 'cash_deposit',
        'stock', 'payroll', 'report', 'history_payments', 'receipt_payments',
    ];

    private const IMAGES = ['card_front', 'card_back', 'header_image', 'footer_image'];

    private const DEFAULTS = [
        'card_text_color' => '#000000',
        'invoice_template' => '1',
        'prescription_template' => '0',
        'header_template' => 'default',
        'footer_user' => 'show',
        'layout' => 'portrait',
        'paper_size' => 'A5',
        'invoice_two_side' => '0',
        'invoice_paid_on_date' => '0',
        'prescription_two_side' => '0',
        'patient_name_bold' => '1',
        'patient_id_bold' => '1',
        'invoice_show_time' => '1',
        'prescription_header' => 'រោគវិនិច្ឆ័យ',
    ];

    public function index(): Response
    {
        authorizePermission('setting:print_setting:view');

        $settings = [];
        foreach (self::DEFAULTS as $key => $default) {
            $settings[$key] = (string) Setting::get(self::PREFIX . $key, $default);
        }

        $images = [];
        foreach (self::IMAGES as $key) {
            $path = Setting::get(self::PREFIX . $key);
            $images[$key] = $path ? tenant_asset($path) : null;
        }

        $saved = json_decode((string) Setting::get(self::PREFIX . 'margins', ''), true) ?: [];
        $margins = [];
        foreach (self::MARGINS as $row) {
            foreach ($this->sides($row) as $side) {
                $margins[$row][$side] = $saved[$row][$side] ?? '';
            }
        }

        return Inertia::render('Tenant/Setting/PrintSetting/Index', [
            'settings' => $settings,
            'images' => $images,
            'margins' => $margins,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        authorizePermission('setting:print_setting:create');

        $imageRules = [];
        foreach (self::IMAGES as $key) {
            $imageRules[$key] = ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'];
            $imageRules['remove_' . $key] = ['nullable', 'boolean'];
        }

        $marginRules = ['margins' => ['required', 'array']];
        foreach (self::MARGINS as $row) {
            foreach ($this->sides($row) as $side) {
                $marginRules["margins.$row.$side"] = ['nullable', 'numeric', 'min:0', 'max:500'];
            }
        }

        $data = $request->validate($imageRules + $marginRules + [
            'card_text_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'invoice_template' => ['required', 'in:0,1,2,3,4,5,6,7'],
            'prescription_template' => ['required', 'in:0,1'],
            'header_template' => ['required', 'in:default,address'],
            'footer_user' => ['required', 'in:show,hide'],
            'layout' => ['required', 'in:portrait,landscape'],
            'paper_size' => ['required', 'in:A4,A5'],
            'invoice_two_side' => ['required', 'in:0,1'],
            'invoice_paid_on_date' => ['required', 'in:0,1'],
            'prescription_two_side' => ['required', 'in:0,1'],
            'patient_name_bold' => ['required', 'in:0,1'],
            'patient_id_bold' => ['required', 'in:0,1'],
            'invoice_show_time' => ['required', 'in:0,1'],
            'prescription_header' => ['nullable', 'string', 'max:255'],
        ]);

        foreach (array_keys(self::DEFAULTS) as $key) {
            Setting::set(self::PREFIX . $key, (string) ($data[$key] ?? ''));
        }

        Setting::set(self::PREFIX . 'margins', json_encode($data['margins']));

        foreach (self::IMAGES as $key) {
            $old = Setting::get(self::PREFIX . $key);

            if ($request->hasFile($key)) {
                $path = $request->file($key)->store('print', 'public');
                if (!$path) {
                    continue;
                }
                Setting::set(self::PREFIX . $key, $path);
            } elseif ($request->boolean('remove_' . $key)) {
                Setting::forget(self::PREFIX . $key);
            } else {
                continue;
            }

            if ($old) {
                Storage::disk('public')->delete($old);
            }
        }

        return redirect()->route('settings.print-settings.index')
            ->with('success', 'Print setting updated successfully.');
    }

    /** Invoice has one extra margin for the QR code. */
    private function sides(string $row): array
    {
        $sides = ['top', 'bottom', 'left', 'right'];

        return $row === 'invoice' ? [...$sides, 'bottom_qr'] : $sides;
    }
}
