<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\ApplicationForm;
use App\Models\Tenant\MedicalHistory;
use App\Models\Tenant\Patient;
use App\Supports\Trait\ClinicInfoTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ApplicationFormController extends Controller
{
    use ClinicInfoTrait;

    public const FORMS = [
        'medical_certificate' => ['kh' => 'វិញ្ញាបនប័ត្រពិនិត្យជំងឺ', 'en' => 'Medical Certificate'],
        'confirmation_letter' => ['kh' => 'លិខិតបញ្ជាក់', 'en' => 'Confirmation Letter'],
        'patient_record' => ['kh' => 'កំណត់ត្រាអ្នកជំងឺ', 'en' => 'Patient Record'],
        'treatment_plan' => ['kh' => 'ផែនការព្យាបាល', 'en' => 'Treatment Plan'],
        'treatment_procedure' => ['kh' => 'នីតិវិធីព្យាបាល', 'en' => 'Treatment Procedure'],
        'surgery' => ['kh' => 'កិច្ចសន្យាវះកាត់', 'en' => 'Surgery form'],
        'post_extraction_instructions' => ['kh' => 'ការណែនាំសម្រាប់ក្រោយពេលដកធ្មេញ', 'en' => 'Post-Extraction Instructions'],
    ];

    public function index(): Response
    {
        authorizePermission('setting:application-form:view');

        $forms = [];
        $i = 1;
        foreach (self::FORMS as $key => $titles) {
            $forms[] = ['no' => $i++, 'key' => $key, 'title_kh' => $titles['kh'], 'title_en' => $titles['en']];
        }

        return Inertia::render('Tenant/Setting/ApplicationForm/Index', [
            'forms' => $forms,
        ]);
    }

    /** Print page: renders the saved (or default) values of one form. */
    public function print(Request $request, string $formType): Response
    {
        authorizePermission('setting:application-form:view');
        abort_unless(isset(self::FORMS[$formType]), 404);
        $this->validateContext($request);

        [$patient, $history] = $this->resolveContext($request);

        return Inertia::render('Tenant/Setting/ApplicationForm/Print', [
            'formType' => $formType,
            'titles' => self::FORMS[$formType],
            'clinic' => $this->getClinicInfo(),
            'values' => $this->buildValues($formType, $patient, $history),
        ]);
    }

    /** JSON for the popup editor: titles, clinic header, and values (saved data over defaults). */
    public function data(Request $request, string $formType): JsonResponse
    {
        authorizePermission('setting:application-form:view');
        abort_unless(isset(self::FORMS[$formType]), 404);
        $this->validateContext($request);

        [$patient, $history] = $this->resolveContext($request);

        return response()->json([
            'formType' => $formType,
            'titles' => self::FORMS[$formType],
            'clinic' => $this->getClinicInfo(),
            'values' => $this->buildValues($formType, $patient, $history),
        ]);
    }

    /** Save the edited values for one visit + form type (stored as JSON). */
    public function store(Request $request, string $formType): JsonResponse
    {
        authorizePermission('setting:application-form:create');
        abort_unless(isset(self::FORMS[$formType]), 404);

        $validated = $request->validate([
            'medical_history_id' => ['required', 'integer', 'exists:medical_histories,id'],
            'patient_id' => ['nullable', 'integer', 'exists:patients,id'],
            'values' => ['present', 'array'],
        ]);

        $history = MedicalHistory::findOrFail($validated['medical_history_id']);

        ApplicationForm::updateOrCreate(
            ['medical_history_id' => $history->id, 'form_type' => $formType],
            [
                'patient_id' => $validated['patient_id'] ?? $history->patient_id,
                'json_data' => json_encode($validated['values'], JSON_UNESCAPED_UNICODE),
            ]
        );

        return response()->json(['status' => true, 'message' => 'Application form saved.']);
    }

    private function validateContext(Request $request): void
    {
        $request->validate([
            'patient_id' => ['nullable', 'integer', 'exists:patients,id'],
            'medical_history_id' => ['nullable', 'integer', 'exists:medical_histories,id'],
        ]);
    }

    private function resolveContext(Request $request): array
    {
        $patient = $request->filled('patient_id') ? Patient::find($request->input('patient_id')) : null;

        $history = null;
        if ($request->filled('medical_history_id')) {
            $history = MedicalHistory::with('doctor')->find($request->input('medical_history_id'));
        } elseif ($patient) {
            $history = MedicalHistory::with('doctor')->where('patient_id', $patient->id)->latest('id')->first();
        }

        if (!$patient && $history) {
            $patient = Patient::find($history->patient_id);
        }

        return [$patient, $history];
    }

    private function buildValues(string $formType, ?Patient $patient, ?MedicalHistory $history): array
    {
        $values = $this->defaults($patient, $history);

        if ($history) {
            $saved = ApplicationForm::where('medical_history_id', $history->id)
                ->where('form_type', $formType)
                ->latest('id')
                ->first();
            $decoded = $saved ? json_decode((string) $saved->json_data, true) : null;
            if (is_array($decoded)) {
                $values = array_merge($values, $decoded);
            }
        }

        return $values;
    }

    private function defaults(?Patient $patient, ?MedicalHistory $history): array
    {
        $now = Carbon::now();
        $gender = strtoupper((string) ($patient?->gender ?? ''));
        $genderKh = $gender === 'M' ? 'ប្រុស' : ($gender === 'F' ? 'ស្រី' : '');

        $planRows = [];
        $procedureRows = [];
        if ($history) {
            foreach ($history->medicalDetails()->with('detailable')->get() as $detail) {
                $name = $detail->detailable?->name ?: ($detail->note ?? '');
                $qty = max(1, (float) ($detail->quantity ?: 1));
                $fee = $detail->unit_price !== null ? '$' . number_format((float) $detail->unit_price * $qty, 2) : '';

                $planRows[] = ['description' => (string) $name, 'fee' => $fee];
                $procedureRows[] = [
                    'date' => $detail->date ? Carbon::parse($detail->date)->format('d/m/Y') : '',
                    'today' => (string) $name,
                    'next' => '',
                    'duration' => '',
                    'fee' => $fee,
                    'doctor' => '',
                ];
            }
        }

        $doctorName = $history?->doctor?->full_name ?? '';

        return [
            // common
            'patient_id' => $patient ? str_pad((string) ($patient->id_number ?: $patient->id), 6, '0', STR_PAD_LEFT) : '',
            'patient_name' => $patient?->full_name ?? '',
            'gender' => $genderKh,
            'age' => (string) ($patient?->age ?? ''),
            'phone' => (string) ($patient?->phone ?? ''),
            'profession' => (string) ($patient?->profession ?? ''),
            'address' => $patient ? (string) ($patient->formatted_address ?: ($patient->address ?? '')) : '',
            'doctor_name' => $doctorName,
            'nationality' => '',
            'cert_no' => '',
            // clinical
            'diagnosis' => (string) ($history?->diagnosis ?? ''),
            'chief_complaint' => (string) ($history?->chief_complaint ?? ''),
            'medical_alert' => (string) ($history?->medical_alert ?? ''),
            'medical_history' => '',
            'notes' => '',
            // medical certificate
            'visit_day' => $now->format('d'),
            'visit_month' => $now->format('m'),
            'visit_year' => $now->format('Y'),
            'diagnosis_2' => '',
            'rest_days' => '',
            'rest_from' => '',
            'rest_to' => '',
            'sign_day' => $now->format('d'),
            'sign_month' => $now->format('m'),
            'sign_year' => $now->format('Y'),
            // confirmation letter
            'letter_date' => $now->format('d/m/Y'),
            'condition' => '',
            'condition_date' => '',
            'visit_date' => $now->format('d/m/Y'),
            'details' => '',
            // treatment plan / procedure
            'plan_date' => $now->format('d/m/Y'),
            'plan_rows' => $planRows,
            'procedure_rows' => $procedureRows,
            // surgery
            'guardian_name' => '',
            'guardian_gender' => '',
            'guardian_age' => '',
            'house_no' => '',
            'street' => '',
            'village' => '',
            'commune' => '',
            'district' => '',
            'province' => '',
            'relation' => '',
            'admit_diagnosis' => (string) ($history?->diagnosis ?? ''),
            'department' => '',
            'admit_day' => '',
            'admit_month' => '',
            'admit_year' => '',
            'sign_place' => '',
        ];
    }
}
