<?php

namespace App\Supports\Trait;

use App\Models\Tenant\Appointment;
use App\Models\Tenant\DentalCondition;
use App\Models\Tenant\Doctor;
use App\Models\Tenant\MedicalHistory;
use App\Models\Tenant\Medicine;
use App\Models\Tenant\Patient;
use App\Models\Tenant\Product;
use App\Models\Tenant\Service;
use App\Models\Tenant\Setting;
use App\Models\UserTenant;
use Carbon\Carbon;

trait BuildsInvoiceFormData
{
    /**
     * Build the shared data required by the existing InvoiceForm component.
     *
     * When $invoice is provided the form is rendered in edit mode. Otherwise
     * the data is prepared for the existing create workflow.
     */
    protected function buildInvoiceFormData(?MedicalHistory $invoice = null): array
    {
        $patients = Patient::select('id', 'id_number', 'firstname', 'lastname', 'phone', 'gender', 'dob')
            ->orderBy('firstname')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'id_number' => $p->id_number,
                    'firstname' => $p->firstname,
                    'lastname' => $p->lastname,
                    'full_name' => trim($p->firstname . ' ' . $p->lastname),
                    'phone' => $p->phone,
                ];
            });

        $doctors = Doctor::with('user.profile')->get()->map(function ($d) {
            return [
                'id' => $d->id,
                'name' => $d->full_name ?: ($d->user?->name ?? 'Doctor #' . $d->id),
            ];
        });

        $assistants = UserTenant::query()
            ->with(['profile'])
            ->where(function ($query) {
                $query->where('is_super_admin', false)
                    ->orWhereNull('is_super_admin');
            })
            ->where(function ($query) {
                $query->whereNotIn('level_access', [UserTenant::SUPER_ADMIN, UserTenant::ADMIN, UserTenant::USER_DEV])
                    ->orWhereNull('level_access');
            })
            ->doesntHave('doctor')
            ->whereDoesntHave('roles', function ($query) {
                $query->whereRaw('LOWER(name) = ?', ['doctor']);
            })
            ->get()
            ->map(function ($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->profile?->full_name ?: ($u->name ?? 'User #' . $u->id),
                ];
            });

        // Requesters available in the "Request by" column. Super admins, admins
        // and developer accounts are intentionally excluded from this list, as
        // are users without a profile (they cannot be identified properly).
        $requesters = UserTenant::query()
            ->with(['profile'])
            ->where(function ($query) {
                $query->where('is_super_admin', false)
                    ->orWhereNull('is_super_admin');
            })
            ->where(function ($query) {
                $query->whereNotIn('level_access', [UserTenant::SUPER_ADMIN, UserTenant::ADMIN, UserTenant::USER_DEV])
                    ->orWhereNull('level_access');
            })
            ->whereHas('profile')
            ->get()
            ->map(function ($u) {
                return [
                    'id' => $u->id,
                    'name' => $u->profile?->full_name ?: ($u->name ?? 'User #' . $u->id),
                ];
            })
            ->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();

        $services = Service::where('status', true)
            ->select('id', 'name', 'price', 'cost', 'code')
            ->orderBy('name')
            ->get();

        $products = Product::where('status', true)
            ->select('id', 'name', 'price', 'cost', 'code', 'qty')
            ->orderBy('name')
            ->get();

        $conditions = DentalCondition::where('is_active', true)
            ->select('id', 'name', 'code', 'default_color')
            ->orderBy('id')
            ->get();

        $medicines = Medicine::orderBy('name')->get(['id', 'name']);

        $options = [
            'patients' => $patients,
            'doctors' => $doctors,
            'assistants' => $assistants,
            'requesters' => $requesters,
            'currentUserId' => auth('tenant')->id() ?? auth()->id(),
            'services' => $services,
            'products' => $products,
            'conditions' => $conditions,
            'medicines' => $medicines,
            'appointmentStatuses' => Appointment::statusLists()->toArray(),
        ];

        if ($invoice) {
            return array_merge([
                'invoice' => $invoice,
            ], $options);
        }

        $defaultPrefix = $this->prefixRepository->getDefault();
        $nextInvoiceInfo = $this->invoiceRepository->generateNextInvoiceNumber(
            $defaultPrefix?->id,
            Carbon::today()->format('Y-m-d')
        );

        $exchangeRateSetting = Setting::get('exchange_rate');
        $exchangeRate = is_numeric($exchangeRateSetting) ? (float) $exchangeRateSetting : 4050.0;

        return array_merge([
            'suggestedInvoiceNumber' => $nextInvoiceInfo['invoice_number'],
            'defaultPrefix' => $defaultPrefix,
            'exchangeRate' => $exchangeRate,
        ], $options);
    }
}
