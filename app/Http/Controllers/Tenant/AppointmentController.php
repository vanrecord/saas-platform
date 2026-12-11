<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Appointment;
use App\Models\Tenant\Doctor;
use App\Models\Tenant\Patient;
use App\Models\Tenant\Reception;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;
use ProtoneMedia\LaravelQueryBuilderInertiaJs\InertiaTable;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class AppointmentController extends Controller
{
    /**
     * Display a listing of appointments.
     */
    public function index(Request $request): Response
    {
        authorizePermission(['appointment:view', 'appointment:create']);

        $globalSearch = AllowedFilter::callback('global', function ($query, $value) {
            if (is_array($value)) {
                $value = implode(',', $value);
            }
            $term = mb_strtolower(trim((string) $value), 'UTF-8');

            $query->where(function ($q) use ($term, $value) {
                $q->where(DB::raw("LOWER(COALESCE(title, ''))"), 'LIKE', "%{$term}%")
                    ->orWhere(DB::raw("LOWER(COALESCE(description, ''))"), 'LIKE', "%{$term}%")
                    ->orWhereHas('doctor.user', function ($dQuery) use ($term) {
                        $dQuery->where(DB::raw("LOWER(COALESCE(name, ''))"), 'LIKE', "%{$term}%");
                    })
                    ->orWhereHas('patient', function ($pQuery) use ($term) {
                        $pQuery->where(DB::raw("LOWER(CONCAT(COALESCE(firstname, ''), ' ', COALESCE(lastname, '')))"), 'LIKE', "%{$term}%")
                            ->orWhere(DB::raw("CAST(id_number AS TEXT)"), 'LIKE', "%{$term}%");
                    });

                if (is_numeric($value)) {
                    $q->orWhere('id', (int) $value);
                }
            });
        });

        $doctorFilter = AllowedFilter::callback('doctor_id', function ($query, $value) {
            if ($value !== null && $value !== '') {
                $query->where('doctor_id', (int) $value);
            }
        });

        $startDateFilter = AllowedFilter::callback('start_date', function ($query, $value) {
            if (!empty($value)) {
                $query->whereDate('start', '>=', Carbon::parse($value)->toDateString());
            }
        });

        $endDateFilter = AllowedFilter::callback('end_date', function ($query, $value) {
            if (!empty($value)) {
                $query->whereDate('start', '<=', Carbon::parse($value)->toDateString());
            }
        });

        $appointments = QueryBuilder::for(Appointment::class)
            ->with(['doctor.user.profile', 'doctor.profile', 'patient'])
            ->defaultSort('-id')
            ->allowedSorts(['id', 'created_at', 'title', 'start', 'patient_id', 'status'])
            ->allowedFilters([
                'status',
                $doctorFilter,
                $startDateFilter,
                $endDateFilter,
                $globalSearch,
            ])
            ->paginate()
            ->withQueryString();

        $doctors = Doctor::with(['user.profile', 'profile'])
            ->get()
            ->map(function ($d) {
                return [
                    'id' => $d->id,
                    'name' => $d->full_name ?: ($d->user?->name ?? 'Doctor #' . $d->id),
                ];
            })
            ->sortBy('name')
            ->values();

        $patients = Patient::orderBy('firstname')
            ->orderBy('lastname')
            ->get(['id', 'firstname', 'lastname', 'id_number']);

        $appointmentStatusOptions = Appointment::statusLists()->toArray();

        return Inertia::render('Tenant/Appointment/Index', [
            'appointments' => $appointments,
            'doctors' => $doctors,
            'patients' => $patients,
            'appointmentStatuses' => $appointmentStatusOptions,
            'appointmentStatusConf' => Appointment::statusConf(),
        ])->table(function (InertiaTable $table) use ($appointmentStatusOptions) {
            $table->perPageOptions(config('core.per_page_option') ?? [10, 15, 30, 50, 100]);
            $table->selectFilter(key: 'status', label: 'Status', options: $appointmentStatusOptions);
            $table->withGlobalSearch();
            $table->column(key: 'actions', label: 'Action');
            $table->column(key: 'id', label: 'Id', sortable: true);
            $table->column(key: 'created_at', label: 'Datetime', sortable: true);
            $table->column(key: 'title', label: 'Title', sortable: true);
            $table->column(key: 'description', label: 'Description');
            $table->column(key: 'start', label: 'Alert Date', sortable: true);
            $table->column(key: 'doctor', label: 'Doctors');
            $table->column(key: 'patient_id', label: 'Patient ID', sortable: true);
            $table->column(key: 'patient', label: 'Patient');
            $table->column(key: 'status', label: 'Status', sortable: true);
        });
    }

    /**
     * Store a newly created standalone appointment.
     */
    public function storeStandalone(Request $request): RedirectResponse
    {
        authorizePermission('appointment:create');

        $validated = $this->validateAppointment($request, true);

        $medicalHistoryId = !empty($validated['medical_history_id'])
            ? (int) $validated['medical_history_id']
            : null;

        $receptionId = !empty($validated['reception_id'])
            ? (int) $validated['reception_id']
            : null;

        if ($medicalHistoryId) {
            $latestReceptionId = Reception::where('invoice_id', $medicalHistoryId)
                ->orderByDesc('id')
                ->value('id');
            $receptionId = $latestReceptionId ? (int) $latestReceptionId : null;
        }

        Appointment::create($this->buildAppointmentAttributes($validated, [
            'patient_id' => (int) $validated['patient_id'],
            'medical_history_id' => $medicalHistoryId,
            'reception_id' => $receptionId,
        ]));

        return redirect()->back()->with('success', 'Appointment created successfully.');
    }

    /**
     * Update the specified standalone appointment.
     */
    public function updateStandalone(Request $request, Appointment $appointment): RedirectResponse
    {
        authorizePermission('appointment:edit');

        $validated = $this->validateAppointment($request, true);

        $appointment->update($this->buildAppointmentAttributes($validated, [
            'patient_id' => (int) $validated['patient_id'],
        ]));

        return redirect()->back()->with('success', 'Appointment updated successfully.');
    }

    /**
     * Remove the specified standalone appointment.
     */
    public function destroyStandalone(Appointment $appointment): RedirectResponse
    {
        authorizePermission('appointment:delete');

        $appointment->delete();

        return redirect()->back()->with('success', 'Appointment deleted successfully.');
    }

    /**
     * Store a newly created appointment for the visit.
     */
    public function store(Request $request, Reception $reception): RedirectResponse
    {
        authorizePermission('appointment:create');

        if (Appointment::where('reception_id', $reception->id)->exists()) {
            return redirect()->back()->withErrors([
                'reception_id' => 'This visit already has an appointment.',
            ]);
        }

        $validated = $this->validateAppointment($request);

        Appointment::create($this->buildAppointmentAttributes($validated, [
            'patient_id' => $reception->patient_id,
            'medical_history_id' => $reception->invoice_id,
            'reception_id' => $reception->id,
        ]));

        return redirect()->back()->with('success', 'Appointment created successfully.');
    }

    /**
     * Update the specified appointment for the visit.
     */
    public function update(Request $request, Reception $reception, Appointment $appointment): RedirectResponse
    {
        authorizePermission('appointment:edit');

        abort_if(
            (int) $appointment->patient_id !== (int) $reception->patient_id,
            403,
            'This appointment does not belong to this visit.'
        );

        $validated = $this->validateAppointment($request);

        $appointment->update($this->buildAppointmentAttributes($validated));

        return redirect()->back()->with('success', 'Appointment updated successfully.');
    }

    /**
     * Remove the specified appointment from the visit.
     */
    public function destroy(Reception $reception, Appointment $appointment): RedirectResponse
    {
        authorizePermission('appointment:delete');

        abort_if(
            (int) $appointment->patient_id !== (int) $reception->patient_id,
            403,
            'This appointment does not belong to this visit.'
        );

        $appointment->delete();

        return redirect()->back()->with('success', 'Appointment deleted successfully.');
    }

    /**
     * Build appointment attribute array from validated input.
     */
    protected function buildAppointmentAttributes(array $validated, array $extra = []): array
    {
        $start = Carbon::parse($validated['start']);
        $end = isset($validated['duration']) && $validated['duration'] !== null && $validated['duration'] !== ''
            ? $start->copy()->addMinutes((int) $validated['duration'])
            : null;

        return array_merge([
            'doctor_id' => $validated['doctor_id'],
            'status' => (int) $validated['status'],
            'title' => $validated['title'],
            'start' => $start,
            'end' => $end,
            'description' => $validated['description'] ?? null,
        ], $extra);
    }

    /**
     * Validate appointment request payload.
     */
    protected function validateAppointment(Request $request, bool $requirePatient = false): array
    {
        $validStatuses = implode(',', array_keys(Appointment::statusConf()));

        $rules = [
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'status' => ['required', 'integer', "in:{$validStatuses}"],
            'title' => ['required', 'string', 'max:255'],
            'start' => ['required', 'date'],
            'duration' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'medical_history_id' => ['nullable', 'integer', 'exists:medical_histories,id'],
            'reception_id' => ['nullable', 'integer', 'exists:receptions,id'],
        ];

        if ($requirePatient) {
            $rules['patient_id'] = ['required', 'integer', 'exists:patients,id'];
        }

        return $request->validate($rules);
    }
}
