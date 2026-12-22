<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\InvoiceRequest;
use App\Models\Tenant\DentalCondition;
use App\Models\Tenant\Doctor;
use App\Models\Tenant\MedicalHistory;
use App\Models\Tenant\Medicine;
use App\Models\Tenant\Patient;
use App\Models\Tenant\Payment;
use App\Models\Tenant\PaymentMethod;
use App\Models\Tenant\Prefix;
use App\Models\Tenant\Product;
use App\Models\Tenant\Reception;
use App\Models\Tenant\Service;
use App\Models\UserTenant;
use App\Repositories\InvoicePrefixRepositoryInterface;
use App\Repositories\InvoiceRepositoryInterface;
use App\Supports\Trait\BuildsInvoiceFormData;
use App\Supports\Trait\ClinicInfoTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;

class InvoiceController extends Controller
{
    use ClinicInfoTrait, BuildsInvoiceFormData;

    protected InvoiceRepositoryInterface $invoiceRepository;
    protected InvoicePrefixRepositoryInterface $prefixRepository;

    public function __construct(
        InvoiceRepositoryInterface $invoiceRepository,
        InvoicePrefixRepositoryInterface $prefixRepository
    ) {
        $this->invoiceRepository = $invoiceRepository;
        $this->prefixRepository = $prefixRepository;
    }

    public function index(): Response
    {
        authorizePermission('accounting:invoice:view');

        $invoices = $this->invoiceRepository->getDataTable();

        // Patients for filter dropdown
        $patients = Patient::select('id', 'id_number', 'firstname', 'lastname', 'phone')
            ->orderBy('firstname')
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'id_number' => $p->id_number,
                    'full_name' => trim($p->firstname . ' ' . $p->lastname),
                    'phone' => $p->phone,
                ];
            });

        $applicationForms = [];
        foreach (ApplicationFormController::FORMS as $key => $titles) {
            $applicationForms[] = ['key' => $key, 'title_kh' => $titles['kh'], 'title_en' => $titles['en']];
        }

        return Inertia::render('Tenant/Invoice/Index', [
            'invoices' => $invoices,
            'patients' => $patients,
            'applicationForms' => $applicationForms,
        ])->table(function (InertiaTable $table) {
            $this->invoiceRepository->columnsDataTable($table);
        });
    }

    public function create(): Response
    {
        authorizePermission('accounting:invoice:create');

        return Inertia::render('Tenant/Invoice/Create', $this->buildInvoiceFormData());
    }

    public function store(InvoiceRequest $request): RedirectResponse
    {
        authorizePermission('accounting:invoice:create');

        $data = $request->validated();
        $this->invoiceRepository->createInvoice($data);

        if (!empty($data['reception_id'])) {
            return redirect()->route('tenant.visits.show', $data['reception_id'])
                ->with('success', 'Invoice created successfully.');
        }

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice created successfully.');
    }

    public function edit($id): Response
    {
        authorizePermission('accounting:invoice:edit');

        $invoice = $this->invoiceRepository->findWithDetails($id);

        return Inertia::render('Tenant/Invoice/Edit', $this->buildInvoiceFormData($invoice));
    }

    public function update(InvoiceRequest $request, $id): RedirectResponse
    {
        authorizePermission('accounting:invoice:edit');

        $data = $request->validated();
        $this->invoiceRepository->updateInvoice($id, $data);

        $visitId = !empty($data['reception_id']) ? $data['reception_id'] : null;
        if ($visitId && Reception::whereKey($visitId)->where('invoice_id', $id)->exists()) {
            return redirect()->route('tenant.visits.show', $visitId)
                ->with('success', 'Invoice updated successfully.');
        }

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice updated successfully.');
    }

    public function show($id): Response
    {
        authorizePermission('accounting:invoice:view');

        $invoice = $this->invoiceRepository->findWithDetails($id);

        $applicationForms = [];
        foreach (ApplicationFormController::FORMS as $key => $titles) {
            $applicationForms[] = ['key' => $key, 'title_kh' => $titles['kh'], 'title_en' => $titles['en']];
        }

        return Inertia::render('Tenant/Invoice/Show', [
            'invoice' => $invoice,
            'applicationForms' => $applicationForms,
        ]);
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('accounting:invoice:delete');

        $this->invoiceRepository->deleteInvoice($id);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully.');
    }

    public function paymentHistory($id): JsonResponse
    {
        authorizePermission('accounting:invoice:view');

        $invoice = MedicalHistory::with([
            'patient',
            'medicalDetails',
            'payments.paymentMethod',
            'payments.verifiedBy.profile',
        ])->findOrFail($id);

        $invoice->recalculateFinancials(false);

        $patient = $invoice->patient;

        // All active payment methods
        $allActiveMethods = PaymentMethod::where('is_disable', false)
            ->orderBy('order')
            ->orderBy('name')
            ->get();

        // ABA KHQR methods: must be active (is_disable = false) and have valid, non-empty integration datas
        $abaMethods = $allActiveMethods->filter(function ($pm) {
            return $pm->hasValidAbaData();
        })->values();

        // Cash methods: active methods without ABA integration requirements
        $cashMethods = $allActiveMethods->filter(function ($pm) {
            return !$pm->hasValidAbaData();
        })->values();

        // If no dedicated cash-only methods exist, allow active methods in cash selection
        if ($cashMethods->isEmpty() && $allActiveMethods->isNotEmpty()) {
            $cashMethods = $allActiveMethods;
        }

        // Grouping by currency preserving legacy structure
        $groupedAba = [];
        foreach ($abaMethods->groupBy('currency') as $curr => $items) {
            $key = $curr ?: 'USD';
            $groupedAba[$key] = $items->values()->map(function ($pm) {
                return [
                    'id' => $pm->id,
                    'name' => $pm->name,
                    'currency' => $pm->currency,
                    'provider' => $pm->provider,
                    'register_ref' => $pm->register_ref,
                    'is_default_payment' => (bool) $pm->is_default_payment,
                    'order' => $pm->order,
                ];
            });
        }

        $groupedCash = [];
        foreach ($cashMethods->groupBy('currency') as $curr => $items) {
            $key = $curr ?: 'CASH PAYMENT';
            $groupedCash[$key] = $items->values()->map(function ($pm) {
                return [
                    'id' => $pm->id,
                    'name' => $pm->name,
                    'currency' => $pm->currency,
                    'provider' => $pm->provider,
                    'register_ref' => $pm->register_ref,
                    'is_default_payment' => (bool) $pm->is_default_payment,
                    'order' => $pm->order,
                ];
            });
        }

        // Default Payment & Auto-Selection logic:
        // Only auto-select if a payment method explicitly has is_default_payment = true.
        $hasValidAba = $abaMethods->isNotEmpty();
        $defaultMethod = $allActiveMethods->firstWhere('is_default_payment', true);

        $activePayment = $hasValidAba ? 'khqr' : 'cash';
        $selectedDefaultMethod = null;

        if ($defaultMethod && !$defaultMethod->is_disable) {
            if ($defaultMethod->hasValidAbaData()) {
                $activePayment = 'khqr';
                $selectedDefaultMethod = $defaultMethod;
            } else {
                $activePayment = 'cash';
                $selectedDefaultMethod = $defaultMethod;
            }
        }

        $defaultCurrency = $selectedDefaultMethod?->currency ?: 'USD';

        // Build account options (from active payment methods register_ref)
        $accounts = [];
        foreach ($allActiveMethods as $pm) {
            if (!empty($pm->register_ref)) {
                $curr = $pm->currency ?: 'USD';
                $acc = $pm->register_ref . '_' . $curr;
                if (!in_array($acc, $accounts)) {
                    $accounts[] = $acc;
                }
            }
        }

        // Payments collection (already eager loaded)
        $payments = $invoice->payments;

        // Transactions list sorted by date/id descending
        $transactions = $payments
            ->sortByDesc('id')
            ->values()
            ->map(function ($p) use ($invoice) {
                return [
                    'id' => $p->id,
                    'date' => $p->date ? Carbon::parse($p->date)->format('Y-m-d H:i:s') : null,
                    'patient_name' => $invoice->patient ? trim($invoice->patient->firstname . ' ' . $invoice->patient->lastname) : '-',
                    'invoice_number' => $invoice->invoice_number_formatted,
                    'currency' => $p->currency ?: 'USD',
                    'amount' => (float) $p->amount,
                    'amount_kh' => (int) $p->amount_kh,
                    'payment_method_id' => $p->payment_method_id,
                    'payment_method_name' => $p->paymentMethod?->name ?: ($p->amount < 0 ? 'Refund' : 'Cash'),
                    'txnref' => $p->txnref,
                    'status' => $p->status ?: 'completed',
                ];
            });

        $totalPaidUsd = (float) $payments->where('amount', '>', 0)->sum('amount');
        $totalPaidKh = (int) $payments->where('amount_kh', '>', 0)->sum('amount_kh');
        $refundedUsd = (float) $payments->where('amount', '<', 0)->sum(function ($p) {
            return abs((float) $p->amount);
        });
        $outstandingBalance = max(0, (float) $invoice->balance);
        $availableCredit = $patient ? (float) ($patient->balance ?? 0) : 0.0;

        return response()->json([
            'invoice' => [
                'id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'invoice_number_formatted' => $invoice->invoice_number_formatted,
                'date' => $invoice->date ? Carbon::parse($invoice->date)->format('Y-m-d') : null,
                'total' => (float) $invoice->total,
                'paid_usd' => (float) $invoice->paid_usd,
                'paid_kh' => (int) $invoice->paid_kh,
                'balance' => (float) $invoice->balance,
                'rate' => (float) ($invoice->rate ?: 4050.0),
                'status' => $invoice->status,
                'status_label' => $invoice->status_label,
            ],
            'patient' => [
                'id' => $patient?->id,
                'name' => $patient ? trim($patient->firstname . ' ' . $patient->lastname) : '',
                'phone' => $patient?->phone,
                'available_credit' => $availableCredit,
            ],
            'active_payment' => $activePayment,
            'has_valid_aba' => $hasValidAba,
            'default_method_id' => $selectedDefaultMethod?->id,
            'default_currency' => $defaultCurrency,
            'aba_payment_methods' => $abaMethods->map(function ($pm) {
                return [
                    'id' => $pm->id,
                    'name' => $pm->name,
                    'provider' => $pm->provider,
                    'is_sponsor' => (bool) $pm->is_sponsor,
                    'is_default_payment' => (bool) $pm->is_default_payment,
                    'order' => $pm->order,
                    'qr_code_url' => $pm->qr_code_url,
                    'register_ref' => $pm->register_ref,
                    'currency' => $pm->currency,
                    'safe_datas' => $pm->safe_datas,
                ];
            }),
            'cash_payment_methods' => $cashMethods->map(function ($pm) {
                return [
                    'id' => $pm->id,
                    'name' => $pm->name,
                    'provider' => $pm->provider,
                    'is_sponsor' => (bool) $pm->is_sponsor,
                    'is_default_payment' => (bool) $pm->is_default_payment,
                    'order' => $pm->order,
                    'qr_code_url' => $pm->qr_code_url,
                    'register_ref' => $pm->register_ref,
                    'currency' => $pm->currency,
                    'safe_datas' => $pm->safe_datas,
                ];
            }),
            'grouped_aba_methods' => $groupedAba,
            'grouped_cash_methods' => $groupedCash,
            'payment_methods' => $allActiveMethods->map(function ($pm) {
                return [
                    'id' => $pm->id,
                    'name' => $pm->name,
                    'provider' => $pm->provider,
                    'is_sponsor' => (bool) $pm->is_sponsor,
                    'is_default_payment' => (bool) $pm->is_default_payment,
                    'order' => $pm->order,
                    'qr_code_url' => $pm->qr_code_url,
                    'register_ref' => $pm->register_ref,
                    'currency' => $pm->currency,
                    'safe_datas' => $pm->safe_datas,
                ];
            }),
            'payment_accounts' => $accounts,
            'transactions' => $transactions,
            'summary' => [
                'total_paid_usd' => $totalPaidUsd,
                'total_paid_kh' => $totalPaidKh,
                'refunded_usd' => $refundedUsd,
                'outstanding_balance' => $outstandingBalance,
                'available_credit' => $availableCredit,
            ],
        ]);
    }

    public function storePayment(Request $request, $id): JsonResponse
    {
        authorizePermission('accounting:payment:create');

        $request->validate([
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'payment_type' => 'nullable|string|in:khqr,cash',
            'amount' => 'required|numeric|min:0',
            'date' => 'required',
            'payment_account' => 'nullable|string|max:100',
            'apply_credit' => 'nullable|boolean',
            'credit_amount' => 'nullable|numeric|min:0',
        ]);

        if ((float) $request->input('amount', 0) > 0 && empty($request->input('payment_method_id'))) {
            throw ValidationException::withMessages([
                'payment_method_id' => ['Please select a payment method.'],
            ]);
        }

        if ($methodId = $request->input('payment_method_id')) {
            $pm = PaymentMethod::find($methodId);
            if (!$pm || $pm->is_disable) {
                throw ValidationException::withMessages([
                    'payment_method_id' => ['The selected payment method is inactive or disabled.'],
                ]);
            }
            if ($request->input('payment_type') === 'khqr' && !$pm->hasValidAbaData()) {
                throw ValidationException::withMessages([
                    'payment_method_id' => ['The selected payment method does not have valid ABA integration data.'],
                ]);
            }
        }

        return DB::transaction(function () use ($request, $id) {
            $invoice = MedicalHistory::with('patient')->lockForUpdate()->findOrFail($id);
            $patient = $invoice->patient;

            // Current state
            $existingPayments = Payment::where('medical_history_id', $invoice->id)->get();
            $currentPaidUsd = (float) $existingPayments->where('amount', '>', 0)->sum('amount');
            $currentRefundedUsd = (float) $existingPayments->where('amount', '<', 0)->sum(fn($p) => abs($p->amount));
            $currentBalance = max(0, (float) $invoice->total - $currentPaidUsd + $currentRefundedUsd);

            $rate = (float) ($invoice->rate ?: 4050.0);
            $paymentDate = $request->input('date') ? Carbon::parse($request->input('date')) : Carbon::now();
            $paymentAccount = $request->input('payment_account');
            if ($paymentAccount === 'null' || empty($paymentAccount)) {
                $paymentAccount = null;
            }

            // 1. Process Applied Credit if requested
            $appliedCredit = 0.0;
            if ($request->boolean('apply_credit') && $patient) {
                $patientBalance = max(0, (float) ($patient->balance ?? 0));
                if ($patientBalance > 0 && $currentBalance > 0) {
                    $requestedCredit = $request->input('credit_amount') !== null ? (float) $request->input('credit_amount') : $currentBalance;
                    $appliedCredit = min($requestedCredit, $patientBalance, $currentBalance);

                    if ($appliedCredit > 0) {
                        // Deduct from patient's account credit
                        $patient->balance = max(0, (float) $patient->balance - $appliedCredit);
                        $patient->save();

                        // Record credit payment
                        Payment::create([
                            'patient_id' => $invoice->patient_id,
                            'medical_history_id' => $invoice->id,
                            'date' => $paymentDate,
                            'amount' => $appliedCredit,
                            'amount_kh' => (int) round($appliedCredit * $rate),
                            'payment_method_id' => $request->input('payment_method_id'),
                            'credit_balance' => $patient->balance,
                            'txnref' => 'CREDIT_APPLIED',
                            'currency' => 'USD',
                        ]);

                        $currentBalance = max(0, $currentBalance - $appliedCredit);
                    }
                }
            }

            // 2. Process Cash / Bank / Method Payment
            $amount = (float) $request->input('amount', 0);
            if ($amount > 0) {
                // Prevent overpayment
                if ($amount > ($currentBalance + 0.001)) {
                    throw ValidationException::withMessages([
                        'amount' => ["Payment amount ($" . number_format($amount, 2) . ") cannot exceed outstanding balance ($" . number_format($currentBalance, 2) . ")."],
                    ]);
                }

                $amountKh = (int) round($amount * $rate);

                Payment::create([
                    'patient_id' => $invoice->patient_id,
                    'medical_history_id' => $invoice->id,
                    'date' => $paymentDate,
                    'amount' => $amount,
                    'amount_kh' => $amountKh,
                    'payment_method_id' => $request->input('payment_method_id'),
                    'txnref' => $paymentAccount,
                    'currency' => 'USD',
                ]);
            }

            // 3. Recalculate invoice balances and status
            $financials = $invoice->recalculateFinancials(true);
            $paidUsd = $financials['paid_usd'];
            $paidKh = $financials['paid_kh'];
            $newBalance = $financials['balance'];

            return response()->json([
                'success' => true,
                'message' => 'Payment recorded successfully.',
                'invoice' => [
                    'id' => $invoice->id,
                    'paid_usd' => $paidUsd,
                    'paid_kh' => $paidKh,
                    'balance' => $newBalance,
                    'status' => $financials['status'],
                    'status_label' => $invoice->fresh()->status_label,
                ],
            ]);
        });
    }

    public function statement($id): Response
    {
        authorizePermission('accounting:invoice:view');

        $invoice = MedicalHistory::with([
            'patient',
            'doctor.user.profile',
            'payments.paymentMethod',
            'payments.verifiedBy.profile',
        ])->findOrFail($id);

        $hospital = null;
        if (function_exists('tenant') && tenant()) {
            $hospital = DB::table('hospitals')->first();
        }

        return Inertia::render('Tenant/Invoice/Statement', [
            'invoice' => $invoice,
            'hospital' => $hospital,
        ]);
    }

    /**
     * Dedicated Invoice Print View matching reference PDF.
     */
    public function print($id): Response
    {
        authorizePermission('accounting:invoice:view');

        $invoice = MedicalHistory::with([
            'patient.addressRecord.province',
            'patient.addressRecord.district',
            'patient.addressRecord.commune',
            'patient.addressRecord.village',
            'doctor.user.profile',
            'assistant.profile',
            'medicalDetails.detailable',
            'medicalDetails.treatmentTeeth',
            'payments.paymentMethod',
            'prefix',
        ])->findOrFail($id);

        $clinic = $this->getClinicInfo();
        $patient = $invoice->patient;

        // Address resolution: column first, then addresses table (as per requirement)
        $patientAddress = $patient?->formatted_address ?: ($patient?->address ?: '');

        // Doctor details
        $doctorName = $invoice->doctor?->full_name 
            ?: ($invoice->doctor?->user?->name ?? '');
        $doctorPhone = $invoice->doctor?->user?->phone 
            ?? $invoice->doctor?->user?->profile?->phone 
            ?? '';

        // Patient details
        $patientName = $patient?->full_name ?: 'N/A';
        $patientSex = $patient?->gender ?: $patient?->sex ?: 'M';
        $patientAge = $patient?->age ?: ($patient?->dob ? Carbon::parse($patient->dob)->age : '');
        $patientId = $patient ? str_pad((string) ($patient->id_number ?: $patient->id), 6, '0', STR_PAD_LEFT) : '';
        $patientPhone = $patient?->phone ?: '';

        // Line items
        $items = [];
        $subtotal = 0.0;
        foreach ($invoice->medicalDetails as $idx => $detail) {
            $qty = max(1, (int) ($detail->quantity ?: 1));
            $unitPrice = (float) ($detail->unit_price ?: 0.0);
            $gross = $qty * $unitPrice;
            $discVal = (float) ($detail->discount ?: 0.0);
            $discAs = $detail->discount_as ?: '%';

            if ($discAs === '%') {
                $discPercent = $discVal;
                $discAmount = $gross * ($discVal / 100);
            } else {
                $discAmount = min($gross, $discVal);
                $discPercent = $gross > 0 ? ($discAmount / $gross) * 100 : 0.0;
            }

            $amount = (float) ($detail->amount ?? ($gross - $discAmount));
            $subtotal += $amount;

            $items[] = [
                'n' => $idx + 1,
                'name' => $detail->item_name ?: ($detail->detailable?->name ?? 'Treatment #' . ($idx + 1)),
                'qty' => $qty,
                'price' => $unitPrice,
                'disc_percent' => $discPercent,
                'disc_amount' => $discAmount,
                'amount' => $amount,
            ];
        }

        $rate = (float) ($invoice->rate ?: 4100.0);
        $overallDiscount = (float) ($invoice->discount_invoice ?: 0.0);
        $overallDiscountType = $invoice->discount_inv_as ?: '%';

        if ($overallDiscountType === '%') {
            $overallDiscountAmount = $subtotal * ($overallDiscount / 100);
        } else {
            $overallDiscountAmount = $overallDiscount;
        }
        $overallDiscountAmount = min($subtotal, max(0, $overallDiscountAmount));
        $total = max(0, $subtotal - $overallDiscountAmount);

        // Payments and Balance
        $paidUsd = (float) ($invoice->paid_usd ?? 0.0);
        $paidKh = (float) ($invoice->paid_kh ?? ($paidUsd * $rate));
        $balanceUsd = (float) ($invoice->balance ?? max(0, $total - $paidUsd));
        $balanceKh = (float) round($balanceUsd * $rate);

        // Invoice Number format
        $invNum = $invoice->invoice_number_formatted ?: $invoice->invoice_number;

        // Quotation number
        $quoteNum = !empty($invoice->estimate_id) ? sprintf('QUT%06d', $invoice->estimate_id) : null;

        return Inertia::render('Tenant/Invoice/Print', [
            'invoice' => [
                'id' => $invoice->id,
                'number' => $invNum,
                'quotation_number' => $quoteNum,
                'date' => $invoice->date ? Carbon::parse($invoice->date)->format('d/m/Y') : Carbon::today()->format('d/m/Y'),
                'printed_at' => Carbon::now()->format('d/m/Y g:i A'),
                'subtotal' => $subtotal,
                'discount' => $overallDiscountAmount,
                'total' => $total,
                'rate' => $rate,
                'paid_usd' => $paidUsd,
                'paid_kh' => $paidKh,
                'balance_usd' => $balanceUsd,
                'balance_kh' => $balanceKh,
                'items' => $items,
                'doctor' => [
                    'name' => $doctorName,
                    'phone' => $doctorPhone,
                ],
                'patient' => [
                    'name' => $patientName,
                    'sex' => $patientSex,
                    'age' => $patientAge,
                    'id' => $patientId,
                    'phone' => $patientPhone,
                    'address' => $patientAddress,
                ],
                'cashier_name' => $invoice->assistant?->name ?? auth()->user()?->name ?? 'fwta owner',
            ],
            'clinic' => $clinic,
        ]);
    }
}
