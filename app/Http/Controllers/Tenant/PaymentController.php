<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Payment;
use App\Models\Tenant\PaymentMethod;
use App\Repositories\PaymentRepositoryInterface;
use App\Supports\KhmerNumber;
use App\Supports\Trait\ClinicInfoTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;

class PaymentController extends Controller
{
    use ClinicInfoTrait;

    protected PaymentRepositoryInterface $paymentRepository;

    public function __construct(PaymentRepositoryInterface $paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
    }

    public function index(Request $request): Response
    {
        authorizePermission('accounting:payment:view');

        $payments = $this->paymentRepository->getDataTable();

        $paymentMethods = PaymentMethod::where('is_activate', true)
            ->orderBy('order')
            ->orderBy('name')
            ->get(['id', 'name', 'provider', 'currency']);

        return Inertia::render('Tenant/Payment/Index', [
            'payments' => $payments,
            'paymentMethods' => $paymentMethods,
        ])->table(function (InertiaTable $table) {
            $this->paymentRepository->columnsDataTable($table);
        });
    }

    public function searchPatients(Request $request): JsonResponse
    {
        authorizePermission('accounting:payment:view');

        $query = trim((string) $request->input('q', ''));

        // Strictly enforce minimum 2 characters
        if (mb_strlen($query) < 2) {
            return response()->json([]);
        }

        $patients = $this->paymentRepository->searchPatients($query);

        return response()->json($patients);
    }

    public function printReceipt($id): Response
    {
        authorizePermission('accounting:payment:receipt.print');

        $payment = $this->paymentRepository->findForReceipt($id);
        $invoice = $payment->medicalHistory;
        $financials = $invoice ? $invoice->recalculateFinancials(false) : [];
        $total = (float) ($financials['total'] ?? $payment->amount);

        // Balance as it stood right after this payment, so reprinting an old receipt stays correct
        $paidSoFar = $invoice
            ? (float) $invoice->payments()->where('id', '<=', $payment->id)->sum('amount')
            : (float) $payment->amount;

        $date = $payment->date ?? $payment->created_at;
        if ($date && $payment->created_at && $date->format('H:i') === '00:00') {
            $date = $date->copy()->setTimeFrom($payment->created_at);
        }

        $receiverId = $payment->user_id ?? $invoice?->user_id ?? auth()->id();

        return Inertia::render('Tenant/Payment/Receipt', [
            'clinic' => $this->getClinicInfo(),
            'receipt' => [
                'date' => $date?->format('d/m/Y H:i') ?? '',
                'name' => $payment->patient_name,
                'amount_words' => KhmerNumber::dollars((float) $payment->amount),
                'ref_no' => $payment->invoice_number,
                'ref_amount' => $total,
                'discount' => (float) ($financials['discount'] ?? 0),
                'amount' => (float) $payment->amount,
                'balance' => max(0, $total - $paidSoFar),
                'advance' => (float) ($payment->patient->balance ?? 0),
                'received_by' => $receiverId ? sprintf('%05d-U', $receiverId) : '',
            ],
        ]);
    }

    public function destroy($id): RedirectResponse
    {
        authorizePermission('accounting:payment:delete');

        $result = $this->paymentRepository->deletePayment((int) $id);

        if (!$result['success']) {
            return redirect()->back()->withErrors(['error' => $result['message']]);
        }

        return redirect()->route('tenant.payments.index')
            ->with('success', $result['message']);
    }
}
