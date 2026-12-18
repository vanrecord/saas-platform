<?php

namespace App\Repositories;

use App\Models\Tenant\DentalCondition;
use App\Models\Tenant\MedicalDetail;
use App\Models\Tenant\MedicalHistory;
use App\Models\Tenant\Patient;
use App\Models\Tenant\Payment;
use App\Models\Tenant\Prefix;
use App\Models\Tenant\Product;
use App\Models\Tenant\Reception;
use App\Models\Tenant\Service;
use App\Models\Tenant\ToothFinding;
use App\Models\Tenant\TreatmentTeeth;
use App\Repositories\Base\BaseRepository;
use Carbon\Carbon;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class InvoiceRepository extends BaseRepository implements InvoiceRepositoryInterface
{
    public function __construct(Container $container)
    {
        $this->setContainer($container)
             ->setModel(MedicalHistory::class)
             ->setRepositoryId('rinvex.repository.uniqueid');
    }

    public function getDataTable()
    {
        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(',', $value);
            }
            $term = strtolower(trim((string) $value));
            $query->where(function ($query) use ($term, $value) {
                $query->where(function ($iq) use ($term) {
                    $iq->where(DB::raw('LOWER(COALESCE(prefix_invoice, \'\'))'), 'LIKE', "%{$term}%")
                       ->orWhere(DB::raw('CAST(invoice_id AS TEXT)'), 'LIKE', "%{$term}%")
                       ->orWhere(DB::raw('CAST(invoice_num_year_series AS TEXT)'), 'LIKE', "%{$term}%");
                })
                ->orWhere(DB::raw('LOWER(COALESCE(diagnosis, \'\'))'), 'LIKE', "%{$term}%")
                ->orWhere(DB::raw('LOWER(COALESCE(visit_type, \'\'))'), 'LIKE', "%{$term}%")
                ->orWhereHas('patient', function ($pQuery) use ($term, $value) {
                    $pQuery->where(DB::raw('LOWER(COALESCE(firstname, \'\'))'), 'LIKE', "%{$term}%")
                           ->orWhere(DB::raw('LOWER(COALESCE(lastname, \'\'))'), 'LIKE', "%{$term}%")
                           ->orWhere(DB::raw("LOWER(CONCAT(COALESCE(firstname, ''), ' ', COALESCE(lastname, '')))"), 'LIKE', "%{$term}%")
                           ->orWhere('phone', 'LIKE', "%{$term}%");

                    if (is_numeric($value)) {
                        $pQuery->orWhere('id_number', (int) $value)
                               ->orWhere('id', (int) $value);
                    }
                });

                if (is_numeric($value)) {
                    $query->orWhere('estimate_id', (int) $value)
                          ->orWhere('id', (int) $value);
                }
            });
        });

        $dateRangeFilter = AllowedFilter::callback('date_range', function ($query, $value) {
            if (is_array($value)) {
                $start = $value['start'] ?? $value[0] ?? null;
                $end = $value['end'] ?? $value[1] ?? null;
            } else {
                $parts = explode(',', (string) $value);
                $start = $parts[0] ?? null;
                $end = $parts[1] ?? null;
            }

            if ($start) {
                $query->whereDate('date', '>=', Carbon::parse($start)->startOfDay());
            }
            if ($end) {
                $query->whereDate('date', '<=', Carbon::parse($end)->endOfDay());
            }
        });

        $startDateFilter = AllowedFilter::callback('start_date', function ($query, $value) {
            if (!empty($value)) {
                $query->whereDate('date', '>=', Carbon::parse($value)->startOfDay());
            }
        });

        $endDateFilter = AllowedFilter::callback('end_date', function ($query, $value) {
            if (!empty($value)) {
                $query->whereDate('date', '<=', Carbon::parse($value)->endOfDay());
            }
        });

        $statusFilter = AllowedFilter::callback('status', function ($query, $value) {
            $val = strtolower(trim((string) $value));
            if ($val === 'paid' || $val === (string) MedicalHistory::PAID) {
                $query->where('status', MedicalHistory::PAID);
            } elseif ($val === 'unpaid' || $val === (string) MedicalHistory::UNPAID) {
                $query->where('status', MedicalHistory::UNPAID);
            } elseif ($val === 'partial' || $val === (string) MedicalHistory::PARTIAL) {
                $query->where('status', MedicalHistory::PARTIAL);
            } elseif ($val === 'refunded' || $val === (string) MedicalHistory::REFUNED) {
                $query->where('status', MedicalHistory::REFUNED);
            } elseif ($val === 'partially_refunded' || $val === 'partially refunded' || $val === (string) MedicalHistory::PARTIALLY_REFUNED) {
                $query->where('status', MedicalHistory::PARTIALLY_REFUNED);
            }
        });

        $invoiceFilter = AllowedFilter::callback('invoice_number', function ($query, $value) {
            $term = strtolower(trim((string) $value));
            if ($term !== '') {
                $query->where(function ($q) use ($term) {
                    $q->where(DB::raw('LOWER(COALESCE(prefix_invoice, \'\'))'), 'LIKE', "%{$term}%")
                      ->orWhere(DB::raw('CAST(invoice_id AS TEXT)'), 'LIKE', "%{$term}%")
                      ->orWhere(DB::raw('CAST(invoice_num_year_series AS TEXT)'), 'LIKE', "%{$term}%");

                    if (is_numeric($term)) {
                        $q->orWhere('id', (int) $term)
                          ->orWhere('invoice_id', (int) $term)
                          ->orWhere('invoice_num_year_series', (int) $term);
                    }
                });
            }
        });

        $paginated = QueryBuilder::for(MedicalHistory::class)
            ->with([
                'patient',
                'doctor.user.profile',
                'assistant.profile',
                'medicalDetails',
                'payments',
            ])
            ->defaultSort('-date', '-id')
            ->allowedFields([
                'id',
                'date',
                'estimate_id',
                'patient_id',
                'doctor_id',
                'user_id',
                'visit_type',
                'diagnosis',
                'status',
                'created_at',
                'updated_at',
            ])
            ->allowedSorts([
                'id',
                'date',
                'estimate_id',
                'patient_id',
                'visit_type',
                'diagnosis',
                'status',
                'created_at',
                AllowedSort::callback('invoice_number', function ($query, $descending) {
                    $dir = $descending ? 'desc' : 'asc';
                    $query->orderBy('invoice_num_year_series', $dir)
                          ->orderBy('invoice_id', $dir)
                          ->orderBy('id', $dir);
                }),
                AllowedSort::callback('patient_id_number', function ($query, $descending) {
                    $dir = $descending ? 'desc' : 'asc';
                    $query->orderBy(
                        Patient::select('id_number')
                            ->whereColumn('patients.id', 'medical_histories.patient_id')
                            ->limit(1),
                        $dir
                    );
                }),
                AllowedSort::callback('patient_name', function ($query, $descending) {
                    $dir = $descending ? 'desc' : 'asc';
                    $query->orderBy(
                        Patient::select(DB::raw("CONCAT(COALESCE(firstname, ''), ' ', COALESCE(lastname, ''))"))
                            ->whereColumn('patients.id', 'medical_histories.patient_id')
                            ->limit(1),
                        $dir
                    );
                }),
            ])
            ->allowedFilters([
                $invoiceFilter,
                'estimate_id',
                'visit_type',
                'diagnosis',
                AllowedFilter::exact('patient_id'),
                $startDateFilter,
                $endDateFilter,
                $dateRangeFilter,
                $statusFilter,
                $globalSearch,
            ])
            ->paginate()
            ->withQueryString();

        $paginated->getCollection()->each(function ($inv) {
            $inv->recalculateFinancials(false);
        });

        return $paginated;
    }

    public function columnsDataTable($table)
    {
        $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
        $table->withGlobalSearch();
        $table->column(key: 'actions', label: 'Action');
        $table->column(key: 'date', label: 'Daily Date', sortable: true);
        $table->column(key: 'invoice_number', label: 'Invoice #', sortable: true, searchable: true);
        $table->column(key: 'estimate_id', label: 'Quote #', sortable: true);
        $table->column(key: 'patient_id_number', label: 'ID Patient', sortable: true);
        $table->column(key: 'patient_name', label: 'Patient', sortable: true);
        $table->column(key: 'visit_type', label: 'Visit Type', sortable: true);
        $table->column(key: 'diagnosis', label: 'Diagnosis', sortable: true);
        $table->column(key: 'total', label: 'Total ($)');
        $table->column(key: 'refunded', label: 'Refunded ($)');
        $table->column(key: 'balance', label: 'Balance ($)');
        $table->column(key: 'status', label: 'Status', sortable: true);
    }

    public function findWithDetails($id)
    {
        $invoice = MedicalHistory::with([
            'patient',
            'doctor.user.profile',
            'assistant.profile',
            'medicalDetails.detailable',
            'medicalDetails.treatmentTeeth.toothFindings.condition',
            'payments.paymentMethod',
            'prefix',
            'receptions.doctor.user.profile',
        ])->findOrFail($id);

        $invoice->recalculateFinancials(true);

        // Prefill the invoice edit form with the clinical fields of the latest
        // visit linked to this invoice. When the invoice has no linked visit,
        // fall back to the values stored on the medical history itself.
        $lastReception = $invoice->receptions
            ->sortBy([['reception_date', 'desc'], ['id', 'desc']])
            ->first();

        $invoice->setAttribute(
            'last_visit_diagnosis',
            $lastReception?->diagnosis ?? $invoice->diagnosis
        );
        $invoice->setAttribute(
            'last_visit_medical_alert',
            $lastReception?->medical_alert ?? $invoice->medical_alert
        );
        $invoice->setAttribute(
            'last_visit_chief_complaint',
            $lastReception?->chief_complaint ?? $invoice->chief_complaint
        );

        // These are virtual display attributes, not real columns. Keep them out
        // of the dirty set so an accidental save never tries to persist them.
        $invoice->syncOriginal();

        return $invoice;
    }

    public function generateNextInvoiceNumber(?int $prefixId = null, ?string $dailyDate = null): array
    {
        $prefix = null;
        if ($prefixId) {
            $prefix = Prefix::find($prefixId);
        }
        if (!$prefix) {
            $prefix = Prefix::where('default_prefix', true)->first();
        }
        if (!$prefix) {
            $prefix = Prefix::first();
        }

        $prefixName = $prefix ? ($prefix->prefix_name ?: 'INV') : 'INV';
        $prefixFormat = $prefix ? ($prefix->prefix_format ?: 'year-series') : 'year-series';
        $prefixDbId = $prefix ? $prefix->id : null;

        $targetDate = $dailyDate ? Carbon::parse($dailyDate) : Carbon::today();
        $year = $targetDate->format('Y');
        $isYearSeries = in_array(strtolower((string) $prefixFormat), ['year-series', 'year_series']);

        // Serialize sequence generation within active PostgreSQL transactions to prevent concurrent duplicates
        if (DB::transactionLevel() > 0 && DB::connection()->getDriverName() === 'pgsql') {
            $lockKey = $isYearSeries ? (90010000 + (int) $year) : 9001000;
            DB::select('SELECT pg_advisory_xact_lock(?)', [$lockKey]);
        }

        if ($isYearSeries) {
            $maxYearSeries = DB::table('medical_histories')
                ->whereNotNull('invoice_num_year_series')
                ->where(function ($q) use ($prefixDbId, $prefixName) {
                    if ($prefixDbId) {
                        $q->where('prefix_id', $prefixDbId)->orWhere('prefix_invoice', $prefixName);
                    } else {
                        $q->where('prefix_invoice', $prefixName);
                    }
                })
                ->whereYear('date', $year)
                ->max('invoice_num_year_series');

            $nextSequence = ((int) ($maxYearSeries ?? 0)) + 1;
            $invoiceNumber = sprintf('%s-%s-%06d', $prefixName, $year, $nextSequence);

            return [
                'invoice_number' => $invoiceNumber,
                'prefix_id' => $prefixDbId,
                'prefix_invoice' => $prefixName,
                'prefix_format' => $prefixFormat,
                'invoice_id' => null,
                'invoice_num_year_series' => $nextSequence,
            ];
        } else {
            // Series: medical_histories_invoice_id_unique is a global unique constraint across all rows
            $maxSeries = DB::table('medical_histories')
                ->whereNotNull('invoice_id')
                ->max('invoice_id');

            $nextSequence = ((int) ($maxSeries ?? 0)) + 1;
            $invoiceNumber = sprintf('%s-%06d', $prefixName, $nextSequence);

            return [
                'invoice_number' => $invoiceNumber,
                'prefix_id' => $prefixDbId,
                'prefix_invoice' => $prefixName,
                'prefix_format' => $prefixFormat,
                'invoice_id' => $nextSequence,
                'invoice_num_year_series' => null,
            ];
        }
    }

    public function createInvoice(array $data)
    {
        return DB::transaction(function () use ($data) {
            $reception = null;
            if (!empty($data['reception_id'])) {
                $reception = Reception::whereKey($data['reception_id'])->lockForUpdate()->first();

                if (!$reception) {
                    throw ValidationException::withMessages([
                        'reception_id' => ['The selected visit does not exist.'],
                    ]);
                }

                if (!empty($reception->invoice_id)) {
                    throw ValidationException::withMessages([
                        'reception_id' => ['This visit already has an invoice.'],
                    ]);
                }

                if (!empty($data['patient_id']) && (int) $data['patient_id'] !== (int) $reception->patient_id) {
                    throw ValidationException::withMessages([
                        'patient_id' => ['The invoice patient must match the visit patient.'],
                    ]);
                }

                // The visit is the source of truth for this invoice.
                $data['patient_id'] = $reception->patient_id;
            }

            $dailyDate = !empty($data['date']) ? Carbon::parse($data['date']) : Carbon::now();
            $prefixId = !empty($data['prefix_id']) ? (int) $data['prefix_id'] : null;

            // Generate safe sequence & number
            $numberInfo = $this->generateNextInvoiceNumber($prefixId, $dailyDate->format('Y-m-d'));

            $exchangeRate = !empty($data['rate']) ? (float) $data['rate'] : 4050.0;
            $overallDiscount = !empty($data['discount_invoice']) ? (float) $data['discount_invoice'] : 0.0;
            $overallDiscountType = !empty($data['discount_inv_as']) ? $data['discount_inv_as'] : '%';

            // Calculate items
            $items = $data['items'] ?? [];
            $subtotal = 0.0;
            $preparedDetails = [];

            foreach ($items as $item) {
                $qty = max(1, (int) ($item['quantity'] ?? 1));
                $unitPrice = max(0, (float) ($item['unit_price'] ?? 0));
                $cost = max(0, (float) ($item['cost'] ?? 0));
                $discount = max(0, (float) ($item['discount'] ?? 0));
                $discountAs = $item['discount_as'] ?? '%';

                $gross = $qty * $unitPrice;
                $rowDiscount = 0.0;
                if ($discountAs === '%') {
                    $rowDiscount = $gross * ($discount / 100);
                } else {
                    $rowDiscount = $discount;
                }
                $rowDiscount = min($gross, max(0, $rowDiscount));
                $amount = max(0, $gross - $rowDiscount);
                $costAmount = $qty * $cost;

                $subtotal += $amount;

                $itemType = strtolower($item['item_type'] ?? 'service');
                $detailableType = $itemType === 'product' ? Product::class : Service::class;
                $detailableId = (int) ($item['detailable_id'] ?? $item['service_id'] ?? 0);

                $operateDate = !empty($item['date']) ? Carbon::parse($item['date'])->format('Y-m-d') : $dailyDate->format('Y-m-d');

                $preparedDetails[] = [
                    'detailable_id' => $detailableId,
                    'detailable_type' => $detailableType,
                    'service_id' => $itemType === 'service' ? $detailableId : null,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'cost' => $cost,
                    'cost_amount' => $costAmount,
                    'discount' => $discount,
                    'discount_as' => $discountAs,
                    'amount' => $amount,
                    'date' => $operateDate,
                    'note' => $item['note'] ?? null,
                    'reception_id' => !empty($data['reception_id']) ? (int) $data['reception_id'] : null,
                    'requested_by' => !empty($item['requested_by'])
                        ? (int) $item['requested_by']
                        : (auth('tenant')->id() ?? auth()->id()),
                    'teeth' => $item['teeth'] ?? [],
                ];
            }

            // Calculate overall discount & total
            $overallDiscountAmount = 0.0;
            if ($overallDiscountType === '%') {
                $overallDiscountAmount = $subtotal * ($overallDiscount / 100);
            } else {
                $overallDiscountAmount = $overallDiscount;
            }
            $overallDiscountAmount = min($subtotal, max(0, $overallDiscountAmount));
            $total = max(0, $subtotal - $overallDiscountAmount);

            // Paid, Refunded, Balance
            $paidUsd = 0.0;
            $paidKh = 0.0;
            $refunded = 0.0;
            $balance = $total;

            $status = MedicalHistory::determineStatus($total, $paidUsd, $refunded, $balance);

            // Assistant / employee handling: employee_id is the canonical field,
            // assistant_id is still accepted for backwards compatibility.
            $employeeId = !empty($data['employee_id'])
                ? (int) $data['employee_id']
                : (!empty($data['assistant_id']) ? (int) $data['assistant_id'] : null);

            // Create Medical History
            $history = MedicalHistory::create([
                'patient_id' => $data['patient_id'],
                'doctor_id' => !empty($data['doctor_id']) ? $data['doctor_id'] : null,
                'user_id' => !empty($data['user_id']) ? $data['user_id'] : ($employeeId ?: auth()->id()),
                'employee_id' => $employeeId,
                'invoice_id' => $numberInfo['invoice_id'],
                'invoice_num_year_series' => $numberInfo['invoice_num_year_series'],
                'prefix_invoice' => $numberInfo['prefix_invoice'],
                'prefix_format' => $numberInfo['prefix_format'],
                'prefix_id' => $numberInfo['prefix_id'],
                'date' => $dailyDate,
                'visit_type' => $data['visit_type'] ?? 'initial',
                'diagnosis' => $data['diagnosis'] ?? null,
                'description' => $data['description'] ?? ($data['examination_notes'] ?? null),
                'medical_alert' => $data['medical_alert'] ?? null,
                'chief_complaint' => $data['chief_complaint'] ?? null,
                'rate' => $exchangeRate,
                'discount_invoice' => $overallDiscount,
                'discount_inv_as' => $overallDiscountType,
                'status' => $status,
                'type' => 'invoice',
                'estimate_id' => !empty($data['estimate_id']) ? $data['estimate_id'] : null,
            ]);

            // Recalculate virtual financials in memory
            $history->recalculateFinancials(false);

            // Save details & treatment teeth
            $odontogramFindings = $data['odontogram_findings'] ?? [];
            $processedToothSurfaces = [];

            foreach ($preparedDetails as $pDetail) {
                $teethData = $pDetail['teeth'];
                unset($pDetail['teeth']);

                $detail = $history->medicalDetails()->create($pDetail);

                if (!empty($teethData) && is_array($teethData)) {
                    $this->syncTreatmentTeethAndFindings(
                        $history,
                        $detail,
                        $teethData,
                        $odontogramFindings,
                        $processedToothSurfaces
                    );
                }
            }

            // Attach any remaining odontogram findings to first detail
            $this->attachUnassignedOdontogramFindings($history, $odontogramFindings, $processedToothSurfaces);

            if ($reception) {
                // Visit Detail flow: attach the new invoice to the existing visit
                // instead of creating a duplicate reception record.
                $reception->update([
                    'invoice_id' => $history->id,
                    'patient_id' => $history->patient_id,
                    'doctor_id' => $history->doctor_id ?: $reception->doctor_id,
                    'employee_id' => $employeeId ?: $reception->employee_id,
                    'visit_type' => $history->visit_type ?: $reception->visit_type,
                    'diagnosis' => $history->diagnosis ?: $reception->diagnosis,
                    'medical_alert' => $history->medical_alert ?: $reception->medical_alert,
                    'chief_complaint' => $history->chief_complaint ?: $reception->chief_complaint,
                ]);
            } else {
                // Existing invoice creation workflow: create the linked reception.
                $receptionDate = !empty($data['date'])
                    ? (Carbon::parse($data['date'])->isToday() ? Carbon::now() : Carbon::parse($data['date'])->setTimeFrom(Carbon::now()))
                    : Carbon::now();

                $newReception = Reception::create([
                    'patient_id' => $history->patient_id,
                    'invoice_id' => $history->id,
                    'doctor_id' => $history->doctor_id,
                    'employee_id' => $employeeId,
                    'reception_date' => $receptionDate,
                    'visit_type' => $history->visit_type ?: 'initial',
                    'diagnosis' => $history->diagnosis,
                    'medical_alert' => $history->medical_alert,
                    'chief_complaint' => $history->chief_complaint ?: ($data['diagnosis'] ?? ($data['description'] ?? ($data['examination_notes'] ?? null))),
                    'status' => Reception::REGISTERED,
                    'notes' => $data['clinical_notes'] ?? ($data['notes'] ?? ($data['examination_notes'] ?? ($data['description'] ?? null))),
                    'created_by' => auth()->id() ?? $history->user_id,
                ]);

                // Link every detail row to the newly created visit.
                MedicalDetail::where('medical_history_id', $history->id)
                    ->whereNull('reception_id')
                    ->update(['reception_id' => $newReception->id]);
            }

            return $history;
        });
    }

    public function updateInvoice($id, array $data)
    {
        return DB::transaction(function () use ($id, $data) {
            $history = MedicalHistory::findOrFail($id);

            $dailyDate = !empty($data['date']) ? Carbon::parse($data['date']) : $history->date;
            $exchangeRate = !empty($data['rate']) ? (float) $data['rate'] : ($history->rate ?: 4050.0);
            $overallDiscount = isset($data['discount_invoice']) ? (float) $data['discount_invoice'] : ($history->discount_invoice ?: 0.0);
            $overallDiscountType = !empty($data['discount_inv_as']) ? $data['discount_inv_as'] : ($history->discount_inv_as ?: '%');

            // Keep the visit link on detail rows even when the request omits it.
            $scopedReceptionId = !empty($data['reception_id'])
                ? (int) $data['reception_id']
                : null;
            $receptionId = $scopedReceptionId
                ?: $history->receptions()->value('id');

            // Calculate items
            $items = $data['items'] ?? [];
            $subtotal = 0.0;
            $preparedDetails = [];

            foreach ($items as $item) {
                $qty = max(1, (int) ($item['quantity'] ?? 1));
                $unitPrice = max(0, (float) ($item['unit_price'] ?? 0));
                $cost = max(0, (float) ($item['cost'] ?? 0));
                $discount = max(0, (float) ($item['discount'] ?? 0));
                $discountAs = $item['discount_as'] ?? '%';

                $gross = $qty * $unitPrice;
                $rowDiscount = 0.0;
                if ($discountAs === '%') {
                    $rowDiscount = $gross * ($discount / 100);
                } else {
                    $rowDiscount = $discount;
                }
                $rowDiscount = min($gross, max(0, $rowDiscount));
                $amount = max(0, $gross - $rowDiscount);
                $costAmount = $qty * $cost;

                $subtotal += $amount;

                $itemType = strtolower($item['item_type'] ?? 'service');
                $detailableType = $itemType === 'product' ? Product::class : Service::class;
                $detailableId = (int) ($item['detailable_id'] ?? $item['service_id'] ?? 0);

                $operateDate = !empty($item['date']) ? Carbon::parse($item['date'])->format('Y-m-d') : $dailyDate->format('Y-m-d');

                $preparedDetails[] = [
                    'id' => $item['id'] ?? null,
                    'detailable_id' => $detailableId,
                    'detailable_type' => $detailableType,
                    'service_id' => $itemType === 'service' ? $detailableId : null,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'cost' => $cost,
                    'cost_amount' => $costAmount,
                    'discount' => $discount,
                    'discount_as' => $discountAs,
                    'amount' => $amount,
                    'date' => $operateDate,
                    'note' => $item['note'] ?? null,
                    'reception_id' => $receptionId,
                    'requested_by' => !empty($item['requested_by'])
                        ? (int) $item['requested_by']
                        : (auth('tenant')->id() ?? auth()->id()),
                    'teeth' => $item['teeth'] ?? [],
                ];
            }

            // Overall discount & total
            $overallDiscountAmount = 0.0;
            if ($overallDiscountType === '%') {
                $overallDiscountAmount = $subtotal * ($overallDiscount / 100);
            } else {
                $overallDiscountAmount = $overallDiscount;
            }
            $overallDiscountAmount = min($subtotal, max(0, $overallDiscountAmount));
            $total = max(0, $subtotal - $overallDiscountAmount);

            // Fetch actual payments and refunds to recalculate balance accurately
            $payments = Payment::where('medical_history_id', $id)->get();
            $paidUsd = (float) $payments->where('amount', '>', 0)->sum('amount');
            $paidKh = (float) $payments->where('amount_kh', '>', 0)->sum('amount_kh');
            $refunded = (float) $payments->where('amount', '<', 0)->sum(function ($p) {
                return abs((float) $p->amount);
            });

            $balance = max(0, $total - $paidUsd + $refunded);

            // Determine status using MedicalHistory constants
            $status = MedicalHistory::determineStatus($total, $paidUsd, $refunded, $balance);

            // Assistant / employee handling (employee_id preferred, assistant_id legacy).
            $employeeId = !empty($data['employee_id'])? $data['employee_id']: null;

            // Update Medical History (Invoice number is strictly preserved)
            $history->update([
                'patient_id' => $data['patient_id'] ?? $history->patient_id,
                'doctor_id' => !empty($data['doctor_id']) ? $data['doctor_id'] : null,
                'user_id' => !empty($data['user_id']) ? $data['user_id'] : ($employeeId ?: $history->user_id),
                'employee_id' => $employeeId,
                'date' => $dailyDate,
                'visit_type' => $data['visit_type'] ?? $history->visit_type,
                'diagnosis' => $data['diagnosis'] ?? $history->diagnosis,
                'description' => $data['description'] ?? $history->description,
                'medical_alert' => array_key_exists('medical_alert', $data) ? $data['medical_alert'] : $history->medical_alert,
                'chief_complaint' => array_key_exists('chief_complaint', $data) ? $data['chief_complaint'] : $history->chief_complaint,
                'rate' => $exchangeRate,
                'discount_invoice' => $overallDiscount,
                'discount_inv_as' => $overallDiscountType,
                'status' => $status,
                'estimate_id' => !empty($data['estimate_id']) ? $data['estimate_id'] : $history->estimate_id,
            ]);

            // Recalculate virtual financials in memory
            $history->recalculateFinancials(false);

            // Sync details: Keep tracked IDs
            $keptDetailIds = [];
            $odontogramFindings = $data['odontogram_findings'] ?? [];
            $processedToothSurfaces = [];

            foreach ($preparedDetails as $pDetail) {
                $detailId = $pDetail['id'];
                $teethData = $pDetail['teeth'];
                unset($pDetail['id'], $pDetail['teeth']);

                $detail = null;
                if ($detailId) {
                    $detail = MedicalDetail::where('medical_history_id', $history->id)->find($detailId);
                }

                if ($detail) {
                    $detail->update($pDetail);
                } else {
                    $detail = $history->medicalDetails()->create($pDetail);
                }

                $keptDetailIds[] = $detail->id;

                // Remove existing treatment teeth and findings for this detail before re-creating
                $oldTeeth = TreatmentTeeth::where('medical_detail_id', $detail->id)->get();
                foreach ($oldTeeth as $ot) {
                    ToothFinding::where('treatment_teeth_id', $ot->id)->forceDelete();
                    $ot->delete();
                }

                if (!empty($teethData) && is_array($teethData)) {
                    $this->syncTreatmentTeethAndFindings(
                        $history,
                        $detail,
                        $teethData,
                        $odontogramFindings,
                        $processedToothSurfaces
                    );
                }
            }

            // Remove deleted medical details and their associated teeth/findings.
            // When saving from a specific visit, only remove details belonging to
            // that visit so other visits' services remain untouched.
            $removedDetailsQuery = MedicalDetail::where('medical_history_id', $history->id)
                ->whereNotIn('id', $keptDetailIds);

            if ($scopedReceptionId) {
                $removedDetailsQuery->where('reception_id', $scopedReceptionId);
            }

            $removedDetails = $removedDetailsQuery->get();

            foreach ($removedDetails as $remDetail) {
                $remTeeth = TreatmentTeeth::where('medical_detail_id', $remDetail->id)->get();
                foreach ($remTeeth as $rt) {
                    ToothFinding::where('treatment_teeth_id', $rt->id)->forceDelete();
                    $rt->delete();
                }
                $remDetail->delete();
            }

            // Attach any remaining unassigned odontogram findings to first detail
            $this->attachUnassignedOdontogramFindings($history, $odontogramFindings, $processedToothSurfaces, $scopedReceptionId);

            // Sync the clinical fields to the latest visit only. When the invoice
            // has no linked visit, only the medical history is updated.
            $lastReception = $history->receptions()
                ->orderByDesc('reception_date')
                ->orderByDesc('id')
                ->first();

            if ($lastReception) {
                $lastReception->update([
                    'patient_id' => $history->patient_id,
                    'doctor_id' => $history->doctor_id,
                    'employee_id' => $employeeId,
                    'visit_type' => $history->visit_type,
                    'diagnosis' => $history->diagnosis,
                    'medical_alert' => $history->medical_alert,
                    'chief_complaint' => $history->chief_complaint,
                ]);
            }

            // Recalculate the invoice status from all of its details (a visit
            // save may only include the services of that single visit).
            $history->recalculateFinancials(true);

            return $history;
        });
    }

    protected function syncTreatmentTeethAndFindings(
        MedicalHistory $history,
        MedicalDetail $detail,
        array $teethData,
        array $odontogramFindings = [],
        array &$processedToothSurfaces = []
    ): void {
        foreach ($teethData as $toothItem) {
            $toothNum = is_array($toothItem) ? ($toothItem['teeth_number'] ?? $toothItem['tooth'] ?? null) : $toothItem;
            if (!$toothNum) {
                continue;
            }

            $toothNumStr = (string) $toothNum;

            $hasTop = !empty($toothItem['class_one']) || !empty($toothItem['surfaces']['top']);
            $hasBottom = !empty($toothItem['class_two']) || !empty($toothItem['surfaces']['bottom']);
            $hasLeft = !empty($toothItem['class_three']) || !empty($toothItem['surfaces']['left']);
            $hasRight = !empty($toothItem['class_four']) || !empty($toothItem['surfaces']['right']);
            $hasCenter = !empty($toothItem['class_five']) || !empty($toothItem['surfaces']['center']);
            $hasWhole = !empty($toothItem['class_six']) || !empty($toothItem['surfaces']['whole']);

            $findingsToCreate = [];

            // 1. Direct findings in toothItem
            if (!empty($toothItem['findings']) && is_array($toothItem['findings'])) {
                foreach ($toothItem['findings'] as $finding) {
                    $surf = $finding['surface'] ?? 'whole';
                    $key = "{$toothNumStr}_{$surf}";
                    $findingsToCreate[$key] = [
                        'surface' => $surf,
                        'dental_condition_id' => $finding['dental_condition_id'] ?? $finding['condition_id'] ?? null,
                        'custom_color' => $finding['custom_color'] ?? $finding['color'] ?? null,
                        'note' => $finding['note'] ?? null,
                        'treatment_status' => $finding['treatment_status'] ?? $finding['status'] ?? 'observed',
                    ];
                    $processedToothSurfaces[$key] = true;

                    if ($surf === 'top') $hasTop = true;
                    if ($surf === 'bottom') $hasBottom = true;
                    if ($surf === 'left') $hasLeft = true;
                    if ($surf === 'right') $hasRight = true;
                    if ($surf === 'center') $hasCenter = true;
                    if ($surf === 'whole') $hasWhole = true;
                }
            }

            // 2. Matching from odontogram_findings payload
            if (!empty($odontogramFindings)) {
                foreach ($odontogramFindings as $oFinding) {
                    if (isset($oFinding['tooth']) && (string) $oFinding['tooth'] === $toothNumStr) {
                        $fServiceId = $oFinding['service_id'] ?? null;
                        if ($fServiceId === null || $fServiceId == $detail->detailable_id || $fServiceId == $detail->service_id) {
                            $surf = $oFinding['surface'] ?? 'whole';
                            $key = "{$toothNumStr}_{$surf}";
                            if (!isset($findingsToCreate[$key])) {
                                $findingsToCreate[$key] = [
                                    'surface' => $surf,
                                    'dental_condition_id' => $oFinding['dental_condition_id'] ?? $oFinding['condition_id'] ?? null,
                                    'custom_color' => $oFinding['custom_color'] ?? $oFinding['color'] ?? null,
                                    'note' => $oFinding['note'] ?? null,
                                    'treatment_status' => $oFinding['treatment_status'] ?? $oFinding['status'] ?? 'observed',
                                ];
                            }
                            $processedToothSurfaces[$key] = true;

                            if ($surf === 'top') $hasTop = true;
                            if ($surf === 'bottom') $hasBottom = true;
                            if ($surf === 'left') $hasLeft = true;
                            if ($surf === 'right') $hasRight = true;
                            if ($surf === 'center') $hasCenter = true;
                            if ($surf === 'whole') $hasWhole = true;
                        }
                    }
                }
            }

            // 3. Fallback: if surfaces were marked boolean but no specific finding was attached
            $surfacesMap = [
                'top' => $hasTop,
                'bottom' => $hasBottom,
                'left' => $hasLeft,
                'right' => $hasRight,
                'center' => $hasCenter,
                'whole' => $hasWhole,
            ];

            foreach ($surfacesMap as $surfName => $isMarked) {
                if ($isMarked) {
                    $key = "{$toothNumStr}_{$surfName}";
                    if (!isset($findingsToCreate[$key])) {
                        $findingsToCreate[$key] = [
                            'surface' => $surfName,
                            'dental_condition_id' => null,
                            'custom_color' => null,
                            'note' => null,
                            'treatment_status' => 'observed',
                        ];
                    }
                    $processedToothSurfaces[$key] = true;
                }
            }

            $treatmentTooth = TreatmentTeeth::create([
                'medical_history_id' => $history->id,
                'medical_detail_id' => $detail->id,
                'teeth_number' => $toothNumStr,
                'class_one' => $hasTop,
                'class_two' => $hasBottom,
                'class_three' => $hasLeft,
                'class_four' => $hasRight,
                'class_five' => $hasCenter,
                'class_six' => $hasWhole,
                'tooth_type' => $toothItem['tooth_type'] ?? null,
                'tooth_status' => $toothItem['tooth_status'] ?? null,
            ]);

            foreach ($findingsToCreate as $fData) {
                ToothFinding::create([
                    'treatment_teeth_id' => $treatmentTooth->id,
                    'dental_condition_id' => $this->resolveValidConditionId($fData['dental_condition_id'] ?? null),
                    'surface' => $fData['surface'] ?? 'whole',
                    'custom_color' => $fData['custom_color'] ?? null,
                    'note' => $fData['note'] ?? null,
                    'treatment_status' => $fData['treatment_status'] ?? 'observed',
                    'created_by' => auth()->id(),
                ]);
            }
        }
    }

    protected function resolveValidConditionId($conditionId): ?int
    {
        if (empty($conditionId) || !is_numeric($conditionId)) {
            return null;
        }

        static $validConditionIds = null;
        if ($validConditionIds === null) {
            if (DentalCondition::count() === 0 && class_exists(\Database\Seeders\DentalConditionSeeder::class)) {
                try {
                    (new \Database\Seeders\DentalConditionSeeder())->run();
                } catch (\Throwable $e) {
                    // Suppress error
                }
            }
            $validConditionIds = DentalCondition::pluck('id')->map(fn($id) => (int) $id)->all();
        }

        $cId = (int) $conditionId;
        return in_array($cId, $validConditionIds, true) ? $cId : null;
    }

    protected function attachUnassignedOdontogramFindings(
        MedicalHistory $history,
        array $odontogramFindings = [],
        array $processedToothSurfaces = [],
        ?int $receptionId = null
    ): void {
        if (empty($odontogramFindings)) {
            return;
        }

        $fallbackQuery = $history->medicalDetails();
        if ($receptionId) {
            $fallbackQuery->where('reception_id', $receptionId);
        }
        $fallbackDetail = $fallbackQuery->first();
        if (!$fallbackDetail) {
            return;
        }

        $unassignedByTooth = [];
        foreach ($odontogramFindings as $oFinding) {
            $toothNumStr = (string) ($oFinding['tooth'] ?? '');
            $surf = $oFinding['surface'] ?? 'whole';
            $key = "{$toothNumStr}_{$surf}";
            if ($toothNumStr !== '' && empty($processedToothSurfaces[$key])) {
                $unassignedByTooth[$toothNumStr][] = $oFinding;
            }
        }

        foreach ($unassignedByTooth as $toothNumStr => $findingsList) {
            $hasTop = collect($findingsList)->contains('surface', 'top');
            $hasBottom = collect($findingsList)->contains('surface', 'bottom');
            $hasLeft = collect($findingsList)->contains('surface', 'left');
            $hasRight = collect($findingsList)->contains('surface', 'right');
            $hasCenter = collect($findingsList)->contains('surface', 'center');
            $hasWhole = collect($findingsList)->contains('surface', 'whole');

            $treatmentTooth = TreatmentTeeth::create([
                'medical_history_id' => $history->id,
                'medical_detail_id' => $fallbackDetail->id,
                'teeth_number' => $toothNumStr,
                'class_one' => $hasTop,
                'class_two' => $hasBottom,
                'class_three' => $hasLeft,
                'class_four' => $hasRight,
                'class_five' => $hasCenter,
                'class_six' => $hasWhole,
            ]);

            foreach ($findingsList as $fData) {
                ToothFinding::create([
                    'treatment_teeth_id' => $treatmentTooth->id,
                    'dental_condition_id' => $this->resolveValidConditionId($fData['dental_condition_id'] ?? $fData['condition_id'] ?? null),
                    'surface' => $fData['surface'] ?? 'whole',
                    'custom_color' => $fData['custom_color'] ?? $fData['color'] ?? null,
                    'note' => $fData['note'] ?? null,
                    'treatment_status' => $fData['treatment_status'] ?? $fData['status'] ?? 'observed',
                    'created_by' => auth()->id(),
                ]);
            }
        }
    }

    public function deleteInvoice($id)
    {
        return DB::transaction(function () use ($id) {
            $history = MedicalHistory::findOrFail($id);
            $history->medicalDetails()->delete();
            $history->treatmentTeeths()->delete();
            $history->receptions()->delete();
            return $history->delete();
        });
    }
}
