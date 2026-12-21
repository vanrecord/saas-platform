<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Appointment;
use App\Models\Tenant\DentalCondition;
use App\Models\Tenant\Doctor;
use App\Models\Tenant\IntakeForm;
use App\Models\Tenant\MedicalDetail;
use App\Models\Tenant\MedicalHistory;
use App\Models\Tenant\Patient;
use App\Models\Tenant\Prefix;
use App\Models\Tenant\Reception;
use App\Models\UserTenant;
use App\Repositories\InvoicePrefixRepositoryInterface;
use App\Repositories\InvoiceRepositoryInterface;
use App\Repositories\PrescriptionRepositoryInterface;
use App\Supports\Trait\BuildsInvoiceFormData;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ReceptionController extends Controller
{
    use BuildsInvoiceFormData;

    protected InvoiceRepositoryInterface $invoiceRepository;
    protected InvoicePrefixRepositoryInterface $prefixRepository;
    protected PrescriptionRepositoryInterface $prescriptionRepository;

    public function __construct(
        InvoiceRepositoryInterface $invoiceRepository,
        InvoicePrefixRepositoryInterface $prefixRepository,
        PrescriptionRepositoryInterface $prescriptionRepository
    ) {
        $this->invoiceRepository = $invoiceRepository;
        $this->prefixRepository = $prefixRepository;
        $this->prescriptionRepository = $prescriptionRepository;
    }

    /**
     * Display a listing of all reception (visit) records.
     */
    public function index(Request $request): Response
    {
        authorizePermission('visit:view');

        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(',', $value);
            }
            $term = mb_strtolower(trim((string) $value), 'UTF-8');
            $cleanNum = ltrim((string) preg_replace('/^vis0*/i', '', $term), '0');

            $query->where(function ($q) use ($term, $cleanNum) {
                $q->whereRaw('LOWER(CAST(reception_number AS TEXT)) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(COALESCE(visit_type, \'\')) LIKE ?', ["%{$term}%"])
                    ->orWhereHas('patient', function ($pQuery) use ($term) {
                        $pQuery->whereRaw('LOWER(COALESCE(firstname, \'\')) LIKE ?', ["%{$term}%"])
                            ->orWhereRaw('LOWER(COALESCE(lastname, \'\')) LIKE ?', ["%{$term}%"])
                            ->orWhereRaw("LOWER(CONCAT(COALESCE(firstname, ''), ' ', COALESCE(lastname, ''))) LIKE ?", ["%{$term}%"])
                            ->orWhereRaw('LOWER(COALESCE(phone, \'\')) LIKE ?', ["%{$term}%"]);
                    })
                    ->orWhereHas('doctor.user', function ($dQuery) use ($term) {
                        $dQuery->whereRaw('LOWER(COALESCE(name, \'\')) LIKE ?', ["%{$term}%"]);
                    })
                    ->orWhereHas('creator', function ($cQuery) use ($term) {
                        $cQuery->whereRaw('LOWER(COALESCE(name, \'\')) LIKE ?', ["%{$term}%"]);
                    });

                if ($cleanNum !== '' && is_numeric($cleanNum)) {
                    $q->orWhere('reception_number', $cleanNum);
                }
            });
        });

        $receptions = QueryBuilder::for(Reception::class)
            ->with([
                'patient',
                'doctor.user.profile',
                'doctor.profile',
                'creator',
            ])
            ->defaultSort('-reception_date', '-id')
            ->allowedSorts([
                'id',
                'reception_date',
                'reception_number',
                'visit_type',
            ])
            ->allowedFilters([
                'reception_number',
                'visit_type',
                $globalSearch,
            ])
            ->paginate()
            ->withQueryString();

        return Inertia::render('Tenant/Visit/Index', [
            'receptions' => $receptions,
        ])->table(function (InertiaTable $table) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->selectFilter(key: 'visit_type', label: 'Visit Type', options: [
                'New' => 'New',
                'Follow up' => 'Follow up',
            ]);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'id', label: 'No.');
            $table->column(key: 'reception_date', label: 'Date', sortable: true);
            $table->column(key: 'reception_number', label: 'Visit No.', sortable: true, searchable: true);
            $table->column(key: 'patient_name', label: 'Patient Name');
            $table->column(key: 'gender', label: 'Gender');
            $table->column(key: 'age', label: 'Age');
            $table->column(key: 'visit_type', label: 'Visit Type', sortable: true);
            $table->column(key: 'doctor_name', label: 'Doctor Name');
            $table->column(key: 'created_by', label: 'Register By');
        });
    }

    /**
     * Display the Visit Detail screen for a specific reception.
     */
    public function show(Reception $reception, ?string $activeTab = null): Response
    {
        authorizePermission('visit:view');

        $reception->load(['patient', 'doctor.user.profile', 'creator']);

        $patient = $reception->patient;
        abort_if(!$patient, 404, 'Patient not found for this visit.');

        $user = auth()->user();
        $allows = function (string $permission) use ($user): bool {
            return $user && ($user->can('all') || $user->is_super_admin || $user->can($permission));
        };

        // Each tab of the Visit Detail screen has its own view permission.
        $tabPermissions = [
            'overview' => $allows('visit:overview:view'),
            'intake-form' => $allows('visit:intake-form:view'),
            'assessment' => $allows('visit:assessment:view'),
            'service-product' => $allows('visit:service-product:view'),
            'treatment-procedure' => $allows('visit:treatment-procedure:view'),
            'prescription' => $allows('visit:prescription:view'),
            'billing' => $allows('visit:billing:view'),
            'appointment' => $allows('visit:appointment:view'),
        ];

        if ($activeTab === null) {
            // Open the first tab the user is allowed to see.
            $activeTab = array_key_first(array_filter($tabPermissions)) ?: 'service-product';
        } elseif (!($tabPermissions[$activeTab] ?? false)) {
            abort(403, 'Unauthorized to view this visit tab.');
        }

        $canViewInvoice = $allows('accounting:invoice:view');
        $canEditInvoice = $allows('accounting:invoice:edit');
        $canCreateInvoice = $allows('accounting:invoice:create');
        $canPayInvoice = $allows('accounting:payment:create');

        $invoice = null;
        if (!empty($reception->invoice_id)) {
            $invoice = $this->invoiceRepository->findWithDetails($reception->invoice_id);

            // The reception and its invoice must belong to the same patient.
            abort_if(
                (int) $invoice->patient_id !== (int) $reception->patient_id,
                403,
                'The invoice does not belong to this visit.'
            );
        }

        $patientInfo = $this->buildPatientInfo($patient);

        // Reuse the exact Invoice Create/Edit form data and workflow.
        if ($invoice && ($canViewInvoice || $canEditInvoice)) {
            $invoiceFormData = $this->buildInvoiceFormData($invoice);
        } elseif (!$invoice && $canCreateInvoice) {
            $invoiceFormData = $this->buildInvoiceFormData();
        } else {
            $invoiceFormData = [
                'doctors' => Doctor::with('user.profile')->get()->map(function ($d) {
                    return [
                        'id' => $d->id,
                        'name' => $d->full_name ?: ($d->user?->name ?? 'Doctor #' . $d->id),
                    ];
                }),
            ];
        }

        // The Billing tab lists all items of the linked invoice, so make sure the
        // invoice (with its medical details) is provided even when the user can
        // view the billing tab without invoice view/edit permissions.
        if ($invoice && $tabPermissions['billing'] && !array_key_exists('invoice', $invoiceFormData)) {
            $invoiceFormData['invoice'] = $invoice;
        }

        $appointmentGlobalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(',', $value);
            }
            $term = mb_strtolower(trim((string) $value), 'UTF-8');

            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(COALESCE(title, \'\')) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(COALESCE(description, \'\')) LIKE ?', ["%{$term}%"])
                    ->orWhereHas('doctor.user', function ($dQuery) use ($term) {
                        $dQuery->whereRaw('LOWER(COALESCE(name, \'\')) LIKE ?', ["%{$term}%"]);
                    });
            });
        });

        $appointments = QueryBuilder::for(Appointment::class)
            ->where('patient_id', $reception->patient_id)
            ->with(['doctor.user.profile', 'doctor.profile'])
            ->defaultSort('-start', '-id')
            ->allowedSorts(['id', 'title', 'start', 'status'])
            ->allowedFilters([
                'title',
                'status',
                $appointmentGlobalSearch,
            ])
            ->paginate()
            ->withQueryString();

        $appointmentStatusOptions = Appointment::statusLists()->toArray();
        $visitAppointmentExists = Appointment::where('reception_id', $reception->id)->exists();
        $intakeForm = ($tabPermissions['intake-form'] || $tabPermissions['assessment'])
            ? IntakeForm::firstOrNew(['reception_id' => $reception->id])
            : null;
        $prescriptions = $activeTab === 'prescription'
            ? $this->prescriptionRepository->getDataTable($reception->id)
            : null;

        return Inertia::render('Tenant/Visit/Show', array_merge([
            'activeTab' => $activeTab,
            'reception' => $reception,
            'patientInfo' => $patientInfo,
            'tabPermissions' => $tabPermissions,
            'intakeForm' => $intakeForm,
            'invoiceExists' => !empty($reception->invoice_id),
            'canViewInvoice' => $canViewInvoice,
            'canEditInvoice' => $canEditInvoice && $invoice !== null,
            'canCreateInvoice' => $canCreateInvoice && $invoice === null,
            'canPayInvoice' => $canPayInvoice && $invoice !== null,
            'prescriptions' => $prescriptions,
            'appointments' => $appointments,
            'visitAppointmentExists' => $visitAppointmentExists,
            'appointmentStatuses' => $appointmentStatusOptions,
            'appointmentStatusConf' => Appointment::statusConf(),
        ], $invoiceFormData))->table(function (InertiaTable $table) use ($activeTab, $appointmentStatusOptions) {
            if ($activeTab === 'prescription') {
                $this->prescriptionRepository->columnsDataTable($table);
                return;
            }

            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->selectFilter(key: 'status', label: 'Status', options: $appointmentStatusOptions);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'doctor', label: 'Doctor');
            $table->column(key: 'status', label: 'Status', sortable: true);
            $table->column(key: 'title', label: 'Title', sortable: true);
            $table->column(key: 'start', label: 'Start', sortable: true);
            $table->column(key: 'duration', label: 'Duration');
            $table->column(key: 'description', label: 'Description');
        });
    }

    /**
     * Display the Overview tab of the Visit Detail screen.
     */
    public function overview(Reception $reception): Response
    {
        return $this->show($reception, 'overview');
    }

    /**
     * Display the Intake Form tab of the Visit Detail screen.
     */
    public function intakeForm(Reception $reception): Response
    {
        return $this->show($reception, 'intake-form');
    }

    /**
     * Display the Assessment tab of the Visit Detail screen.
     */
    public function assessment(Reception $reception): Response
    {
        return $this->show($reception, 'assessment');
    }

    /**
     * Display the Service/Product tab of the Visit Detail screen.
     */
    public function serviceProduct(Reception $reception): Response
    {
        return $this->show($reception, 'service-product');
    }

    /**
     * Display every service/product of the invoice linked to a visit.
     *
     * The Service/Product tab only shows the items added on the current
     * reception. This read-only screen lists all items of the invoice, no
     * matter which visit they were added on.
     */
    public function allServices(Reception $reception): Response
    {
        authorizePermission('visit:service-product:view');

        $reception->load(['patient', 'doctor.user.profile', 'creator']);

        $patient = $reception->patient;
        abort_if(!$patient, 404, 'Patient not found for this visit.');

        $invoiceSummary = null;
        $items = [];

        if (!empty($reception->invoice_id)) {
            $invoice = $this->invoiceRepository->findWithDetails($reception->invoice_id);

            // The reception and its invoice must belong to the same patient.
            abort_if(
                (int) $invoice->patient_id !== (int) $reception->patient_id,
                403,
                'The invoice does not belong to this visit.'
            );

            $invoice->loadMissing(['medicalDetails.requestedBy.profile']);

            $items = $invoice->medicalDetails
                ->sortBy([['date', 'asc'], ['id', 'asc']])
                ->map(function (MedicalDetail $detail) {
                    return [
                        'id' => $detail->id,
                        'date' => $detail->date?->format('Y-m-d'),
                        'item_type' => $detail->item_type,
                        'name' => $detail->detailable?->name ?: ($detail->item_name ?: 'Item #' . $detail->detailable_id),
                        'teeth' => $detail->treatmentTeeth
                            ->map(fn ($tooth) => $tooth->teeth_number)
                            ->filter()
                            ->values()
                            ->all(),
                        'requested_by' => $detail->requestedBy?->profile?->full_name ?: $detail->requestedBy?->name,
                        'quantity' => (int) $detail->quantity,
                        'unit_price' => (float) $detail->unit_price,
                        'discount' => (float) $detail->discount,
                        'discount_as' => $detail->discount_as,
                        'amount' => (float) $detail->amount,
                        'reception_id' => $detail->reception_id,
                        'tooth_records' => $detail->treatmentTeeth
                            ->map(function ($tooth) {
                                return [
                                    'teeth_number' => (string) $tooth->teeth_number,
                                    'surfaces' => [
                                        'top' => (bool) $tooth->class_one,
                                        'bottom' => (bool) $tooth->class_two,
                                        'left' => (bool) $tooth->class_three,
                                        'right' => (bool) $tooth->class_four,
                                        'center' => (bool) $tooth->class_five,
                                        'whole' => (bool) $tooth->class_six,
                                    ],
                                    'findings' => $tooth->toothFindings
                                        ->map(function ($finding) {
                                            return [
                                                'surface' => $finding->surface,
                                                'dental_condition_id' => $finding->dental_condition_id,
                                                'condition_code' => $finding->condition?->code ?? '',
                                                'custom_color' => $finding->custom_color,
                                                'color' => $finding->custom_color ?: ($finding->condition?->default_color ?: '#d83c43'),
                                                'treatment_status' => $finding->treatment_status ?: 'observed',
                                                'note' => $finding->note,
                                            ];
                                        })
                                        ->values()
                                        ->all(),
                                ];
                            })
                            ->values()
                            ->all(),
                    ];
                })
                ->values()
                ->all();

            $invoiceSummary = [
                'id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number_formatted,
                'date' => $invoice->date?->format('Y-m-d'),
                'status_label' => $invoice->status_label,
                'examination_notes' => $invoice->description ?? '',
            ];
        }

        $conditions = DentalCondition::where('is_active', true)
            ->select('id', 'name', 'code', 'default_color')
            ->orderBy('id')
            ->get()
            ->map(function ($condition) {
                return [
                    'id' => $condition->id,
                    'name' => $condition->name,
                    'code' => $condition->code,
                    'default_color' => $condition->default_color ?: '#d83c43',
                ];
            })
            ->values()
            ->all();

        return Inertia::render('Tenant/Visit/AllServices', [
            'reception' => $reception,
            'patientInfo' => $this->buildPatientInfo($patient),
            'invoice' => $invoiceSummary,
            'items' => $items,
            'conditions' => $conditions,
        ]);
    }

    /**
     * Display the Prescription tab of the Visit Detail screen.
     */
    public function prescription(Reception $reception): Response
    {
        return $this->show($reception, 'prescription');
    }

    /**
     * Display the Treatment Procedure tab of the Visit Detail screen.
     */
    public function treatmentProcedure(Reception $reception): Response
    {
        return $this->show($reception, 'treatment-procedure');
    }

    /**
     * Display the Billing tab of the Visit Detail screen.
     */
    public function billing(Reception $reception): Response
    {
        return $this->show($reception, 'billing');
    }

    /**
     * Display the Appointment tab of the Visit Detail screen.
     */
    public function appointment(Reception $reception): Response
    {
        return $this->show($reception, 'appointment');
    }

    /**
     * Display the Patient Visit Registration page.
     */
    public function create(Request $request): Response
    {
        authorizePermission('appointment:create');

        $selectedPatient = null;
        $existingInvoices = [];

        if ($request->filled('patient_id')) {
            $selectedPatient = Patient::find($request->query('patient_id'));
            if ($selectedPatient) {
                $existingInvoices = $this->formatPatientInvoices($selectedPatient);
            }
        }

        // Retrieve doctors from tenant staff/users
        $doctors = Doctor::with('user.profile')
            ->get()
            ->map(function ($doc) {
                return [
                    'id' => $doc->id,
                    'name' => $doc->full_name ?: ($doc->user?->name ?? 'Dr. #' . $doc->id),
                    'email' => $doc->email,
                ];
            });

        if ($doctors->isEmpty()) {
            $doctors = UserTenant::select('id', 'name', 'email')->get();
        }

        return Inertia::render('Tenant/Visit/Register', [
            'selectedPatient' => $selectedPatient,
            'existingInvoices' => $existingInvoices,
            'doctors' => $doctors,
            'suggestedInvoiceReference' => 'INV-' . date('Ymd') . '-0001',
            'tenant' => [
                'name' => tenant('name') ?? 'Dental Clinic',
                'company' => tenant('company') ?? tenant('name') ?? 'Dental Clinic',
                'logo' => tenant('logo') ?? null,
            ],
        ]);
    }

    /**
     * Store a newly created patient visit registration.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'workflow_option' => ['required', 'in:new_invoice,follow_up'],
            'invoice_id' => ['nullable', 'required_if:workflow_option,follow_up', 'exists:medical_histories,id'],
            'visit_type' => ['required', 'string', 'max:255'],
            'doctor_id' => ['nullable'],
            'doctor_name' => ['nullable', 'string', 'max:255'],
            'chief_complaint' => ['nullable', 'string', 'max:1000'],
            'clinical_notes' => ['nullable', 'string', 'max:2000'],
            'reception_type' => ['nullable', 'string', 'max:255'],
            'outstanding_balance' => ['nullable', 'numeric', 'min:0'],
        ]);

        $patient = Patient::findOrFail($validated['patient_id']);

        $result = DB::transaction(function () use ($validated, $patient) {
            $doctorId = !empty($validated['doctor_id']) ? (int) $validated['doctor_id'] : null;

            if ($validated['workflow_option'] === 'new_invoice') {
                // Option A: Create New Invoice
                $defaultPrefix = $this->prefixRepository->getDefault() ?: Prefix::first();
                $prefixId = $defaultPrefix?->id;
                $dailyDate = Carbon::today()->format('Y-m-d');
                $numberInfo = $this->invoiceRepository->generateNextInvoiceNumber($prefixId, $dailyDate);

                $rate = 4050.0;
                $settingRate = \App\Models\Tenant\Setting::get('exchange_rate');
                if ($settingRate !== null && is_numeric($settingRate)) {
                    $rate = (float) $settingRate;
                }

                $invoice = MedicalHistory::create([
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctorId,
                    'user_id' => auth()->id(),
                    'invoice_id' => $numberInfo['invoice_id'],
                    'invoice_num_year_series' => $numberInfo['invoice_num_year_series'],
                    'prefix_invoice' => $numberInfo['prefix_invoice'],
                    'prefix_format' => $numberInfo['prefix_format'],
                    'prefix_id' => $numberInfo['prefix_id'],
                    'date' => Carbon::today(),
                    'visit_type' => $validated['visit_type'],
                    'diagnosis' => null,
                    'description' => $validated['chief_complaint'] ?? null,
                    'chief_complaint' => $validated['chief_complaint'] ?? null,
                    'rate' => $rate,
                    'discount_invoice' => 0.0,
                    'discount_inv_as' => '%',
                    'status' => MedicalHistory::UNPAID, // 2 (Unpaid)
                    'type' => 'invoice',
                ]);

                // Create Reception linked to the new Invoice
                $reception = Reception::create([
                    'patient_id' => $patient->id,
                    'invoice_id' => $invoice->id,
                    'doctor_id' => $doctorId,
                    'reception_date' => Carbon::now(),
                    'visit_type' => $validated['visit_type'],
                    'chief_complaint' => $validated['chief_complaint'] ?? null,
                    'status' => Reception::REGISTERED,
                    'notes' => $validated['clinical_notes'] ?? null,
                    'created_by' => auth()->id(),
                ]);

                return ['invoice' => $invoice, 'reception' => $reception];
            } else {
                // Option B: Select Existing Invoice (Follow-up Visit)
                $invoice = MedicalHistory::where('id', $validated['invoice_id'])
                    ->where('patient_id', $patient->id)
                    ->firstOrFail();

                // Create Reception linked to existing invoice (do NOT duplicate or alter invoice)
                $reception = Reception::create([
                    'patient_id' => $patient->id,
                    'invoice_id' => $invoice->id,
                    'doctor_id' => $doctorId,
                    'reception_date' => Carbon::now(),
                    'visit_type' => $validated['visit_type'],
                    'chief_complaint' => $validated['chief_complaint'] ?? null,
                    'status' => Reception::REGISTERED,
                    'notes' => $validated['clinical_notes'] ?? null,
                    'created_by' => auth()->id(),
                ]);

                return ['invoice' => $invoice, 'reception' => $reception];
            }
        });

        $invoice = $result['invoice'];

        $user = auth()->user();
        $can = function (string $permission) use ($user): bool {
            return $user && ($user->can('all') || $user->is_super_admin || $user->can($permission));
        };

        $success = "Patient {$patient->full_name} has been successfully registered for visit.";

        // Users who can view the Visit menu land on the visit list.
        if ($can('visit:view')) {
            return redirect()->route('tenant.visits.index')->with('success', $success);
        }

        // Users who can view invoices keep the old flow and go to the invoice.
        if ($can('accounting:invoice:view')) {
            return redirect()->route('invoices.edit', $invoice->id)
                ->with('success', "{$success} Redirected to Invoice #{$invoice->invoice_number_formatted}.");
        }

        // Everyone else stays on the registration page.
        return redirect()->route('tenant.visit.create')->with('success', $success);
    }

    /**
     * API: Get all existing invoices for a specific patient sorted by date DESC.
     */
    public function getPatientInvoices(Patient $patient): JsonResponse
    {
        return response()->json($this->formatPatientInvoices($patient));
    }

    /**
     * Normalise the patient data shared by the Visit Detail screens.
     */
    protected function buildPatientInfo(Patient $patient): array
    {
        return [
            'id' => $patient->id,
            'name' => $patient->full_name,
            'full_name' => $patient->full_name,
            'firstname' => $patient->firstname,
            'lastname' => $patient->lastname,
            'gender' => $patient->gender,
            'age' => $patient->dob ? Carbon::parse($patient->dob)->age : $patient->age,
            'patient_code' => $patient->patient_number,
            'id_number' => $patient->id_number,
            'dob' => $patient->date_of_birth,
            'phone' => $patient->phone,
            'avatar_url' => $patient->avatar_url,
        ];
    }

    /**
     * Format invoices list for patient.
     */
    protected function formatPatientInvoices(Patient $patient)
    {
        return MedicalHistory::where('patient_id', $patient->id)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->get()
            ->map(function ($inv) {
                $invNum = $inv->invoice_number_formatted;
                $invDate = $inv->date ? Carbon::parse($inv->date)->format('Y-m-d') : 'N/A';
                $status = $inv->status_label;
                $balance = '$' . number_format((float) ($inv->balance ?? 0), 2);
                return [
                    'id' => $inv->id,
                    'invoice_number' => $invNum,
                    'date' => $invDate,
                    'status' => $status,
                    'balance' => (float) ($inv->balance ?? 0),
                    'balance_formatted' => $balance,
                    'total' => (float) ($inv->total ?? 0),
                    'display_label' => "{$invNum} - {$invDate} - {$status} - {$balance}",
                ];
            });
    }

    /**
     * API: Search existing patients by ID, Name, Phone, or Email.
     */
    public function searchPatients(Request $request): JsonResponse
    {
        $search = trim($request->query('q', ''));

        if (mb_strlen($search) < 2) {
            return response()->json([]);
        }

        $term = mb_strtolower($search, 'UTF-8');

        $patients = Patient::query()
            ->where(function ($query) use ($term, $search) {
                $query->whereRaw('LOWER(firstname) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(lastname) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw("LOWER(CONCAT(COALESCE(firstname, ''), ' ', COALESCE(lastname, ''))) LIKE ?", ["%{$term}%"])
                    ->orWhereRaw('LOWER(phone) LIKE ?', ["%{$term}%"])
                    ->orWhereRaw('LOWER(email) LIKE ?', ["%{$term}%"]);

                if (is_numeric($search)) {
                    $query->orWhere('id_number', (int) $search)
                        ->orWhere('id', (int) $search);
                }
            })
            ->latest('id')
            ->take(10)
            ->get();

        return response()->json($patients);
    }

    /**
     * API: Quick Create Patient from modal.
     */
    public function quickCreatePatient(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'firstname' => ['nullable', 'string', 'max:50'],
            'lastname' => ['nullable', 'string', 'max:50'],
            'full_name' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'max:10'],
            'sex' => ['nullable', 'string', 'max:10'],
            'dob' => ['nullable', 'date'],
            'date_of_birth' => ['nullable', 'date'],
            'profession' => ['nullable', 'string', 'max:255'],
            'occupation' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);

        $firstname = trim($validated['firstname'] ?? '');
        $lastname = trim($validated['lastname'] ?? '');

        if ($firstname === '' && $lastname === '' && !empty($validated['full_name'])) {
            $parts = explode(' ', trim($validated['full_name']), 2);
            $firstname = $parts[0] ?? '';
            $lastname = $parts[1] ?? '';
        }

        $dob = $validated['dob'] ?? $validated['date_of_birth'] ?? null;
        $gender = $validated['gender'] ?? $validated['sex'] ?? 'male';
        $profession = $validated['profession'] ?? $validated['occupation'] ?? null;

        $age = null;
        if ($dob) {
            try {
                $age = Carbon::parse($dob)->age;
            } catch (\Throwable $e) {}
        }

        $patient = Patient::create([
            'firstname' => $firstname ?: 'New',
            'lastname' => $lastname ?: 'Patient',
            'gender' => $gender,
            'dob' => $dob,
            'age' => $age,
            'phone' => $validated['phone'] ?? null,
            'profession' => $profession,
            'address' => $validated['address'] ?? null,
        ]);

        return response()->json($patient, 201);
    }
}
