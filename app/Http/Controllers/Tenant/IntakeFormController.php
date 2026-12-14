<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\IntakeForm;
use App\Models\Tenant\MedicalHistory;
use App\Models\Tenant\Reception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class IntakeFormController extends Controller
{
    /**
     * Display the intake form for the reception created during registration.
     */
    public function edit(Reception $reception): Response
    {
        authorizePermission(['appointment:create', 'visit:intake-form:view', 'visit:view']);

        $invoice = $this->resolveInvoice($reception);

        $reception->load(['patient', 'doctor.user.profile']);

        $intakeForm = IntakeForm::firstOrNew(['reception_id' => $reception->id]);

        $habit = $this->normalizeJson($intakeForm->habit, $this->defaultHabit());
        $habit['betel_nut'] = (bool) ($habit['betel_nut'] ?? false);

        $examination = $this->normalizeJson($intakeForm->examination, $this->defaultExamination());

        return Inertia::render('Tenant/IntakeForm/Edit', [
            'reception' => [
                'id' => $reception->id,
                'reception_number' => $reception->reception_number,
                'reception_date' => optional($reception->reception_date)->format('M d, Y h:i A'),
                'visit_type' => $reception->visit_type,
                'status' => $reception->status,
                'chief_complaint' => $reception->chief_complaint,
                'diagnosis' => $reception->diagnosis,
                'medical_alert' => $reception->medical_alert,
                'notes' => $reception->notes,
                'doctor_name' => $reception->doctor?->full_name ?: null,
                'patient' => [
                    'id' => $reception->patient?->id,
                    'full_name' => $reception->patient?->full_name,
                    'patient_number' => $reception->patient?->patient_number,
                    'gender' => $this->formatGender($reception->patient?->gender),
                    'dob' => optional($reception->patient?->dob)->format('M d, Y'),
                    'age' => $reception->patient?->age,
                    'phone' => $reception->patient?->phone,
                    'email' => $reception->patient?->email,
                    'address' => $reception->patient?->address,
                ],
                'invoice' => [
                    'id' => $invoice->id,
                    'invoice_number' => $invoice->invoice_number_formatted,
                ],
            ],
            'intakeForm' => [
                'id' => $intakeForm->exists ? $intakeForm->id : null,
                'description' => $intakeForm->description ?? '',
                'past_medical_history' => $intakeForm->past_medical_history ?? '',
                'habit' => $habit,
                'examination' => $examination,
            ],
        ]);
    }

    /**
     * Create or update the intake form and return to the linked invoice.
     */
    public function update(Request $request, Reception $reception): RedirectResponse
    {
        authorizePermission(['appointment:create', 'visit:intake-form:view', 'visit:assessment:view', 'visit:view']);

        $redirectTo = $request->input('redirect_to');
        $invoice = in_array($redirectTo, ['visit', 'assessment'], true)
            ? null
            : $this->resolveInvoice($reception);

        $validated = $request->validate([
            'chief_complaint' => ['nullable', 'string', 'max:255'],
            'medical_alert' => ['nullable', 'string', 'max:2000'],
            'description' => ['nullable', 'string', 'max:5000'],
            'diagnosis' => ['nullable', 'string', 'max:5000'],
            'past_medical_history' => ['nullable', 'string', 'max:5000'],
            'habit' => ['nullable', 'array'],
            'habit.smoking' => ['nullable', 'string', 'max:30'],
            'habit.alcohol' => ['nullable', 'string', 'max:30'],
            'habit.betel_nut' => ['nullable', 'boolean'],
            'habit.exercise' => ['nullable', 'string', 'max:50'],
            'habit.diet' => ['nullable', 'string', 'max:500'],
            'habit.allergies' => ['nullable', 'string', 'max:500'],
            'habit.notes' => ['nullable', 'string', 'max:1000'],
            'examination' => ['nullable', 'array'],
            'examination.blood_pressure' => ['nullable', 'string', 'max:30'],
            'examination.heart_rate' => ['nullable', 'string', 'max:30'],
            'examination.respiratory_rate' => ['nullable', 'string', 'max:30'],
            'examination.temperature' => ['nullable', 'string', 'max:30'],
            'examination.weight' => ['nullable', 'string', 'max:30'],
            'examination.height' => ['nullable', 'string', 'max:30'],
            'examination.findings' => ['nullable', 'string', 'max:5000'],
            'examination.notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $habit = $this->normalizeJson($validated['habit'] ?? null, $this->defaultHabit());
        $habit['betel_nut'] = (bool) ($habit['betel_nut'] ?? false);

        $examination = $this->normalizeJson($validated['examination'] ?? null, $this->defaultExamination());

        DB::transaction(function () use ($reception, $validated, $habit, $examination, $redirectTo) {
            // Serialize saves for this reception so concurrent submissions cannot create duplicates.
            $lockedReception = Reception::whereKey($reception->getKey())->lockForUpdate()->firstOrFail();

            if ($redirectTo === 'assessment') {
                $lockedReception->update([
                    'chief_complaint' => $validated['chief_complaint'] ?? null,
                    'medical_alert' => $validated['medical_alert'] ?? null,
                    'diagnosis' => $validated['diagnosis'] ?? null,
                ]);
                return;
            }

            $intakeForm = IntakeForm::firstOrNew(['reception_id' => $reception->id]);
            $intakeForm->fill([
                'reception_id' => $reception->id,
                'description' => $validated['description'] ?? null,
                'past_medical_history' => $validated['past_medical_history'] ?? null,
                'habit' => $habit,
                'examination' => $examination,
            ]);
            $intakeForm->save();

            $receptionUpdates = [];
            foreach (['chief_complaint', 'diagnosis', 'medical_alert'] as $field) {
                if (array_key_exists($field, $validated)) {
                    $receptionUpdates[$field] = $validated[$field];
                }
            }
            if (!empty($receptionUpdates)) {
                $lockedReception->update($receptionUpdates);
            }
        });

        if ($redirectTo === 'assessment') {
            return redirect()
                ->route('tenant.visits.assessment', $reception->id)
                ->with('success', 'Assessment saved successfully.');
        }

        if ($redirectTo === 'visit') {
            return redirect()
                ->route('tenant.visits.intake-form', $reception->id)
                ->with('success', 'Intake form saved successfully.');
        }

        return redirect()
            ->route('invoices.edit', $invoice->id)
            ->with('success', 'Intake form saved successfully. Continue editing the invoice.');
    }

    /**
     * Resolve and validate the invoice that belongs to the reception's patient.
     */
    protected function resolveInvoice(Reception $reception): MedicalHistory
    {
        $invoice = $reception->invoice;

        abort_unless(
            $invoice && (int) $invoice->patient_id === (int) $reception->patient_id,
            404,
            'The invoice linked to this reception could not be found.'
        );

        return $invoice;
    }

    /**
     * Merge stored JSON with the default intake form structure.
     */
    protected function normalizeJson($value, array $defaults): array
    {
        if (is_string($value) && $value !== '') {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : null;
        }

        return is_array($value) ? array_merge($defaults, $value) : $defaults;
    }

    protected function defaultHabit(): array
    {
        return [
            'smoking' => 'never',
            'alcohol' => 'never',
            'betel_nut' => false,
            'exercise' => 'never',
            'diet' => '',
            'allergies' => '',
            'notes' => '',
        ];
    }

    protected function defaultExamination(): array
    {
        return [
            'blood_pressure' => '',
            'heart_rate' => '',
            'respiratory_rate' => '',
            'temperature' => '',
            'weight' => '',
            'height' => '',
            'findings' => '',
            'notes' => '',
        ];
    }

    protected function formatGender(?string $gender): ?string
    {
        return match (strtoupper((string) $gender)) {
            'M', 'MALE' => 'Male',
            'F', 'FEMALE' => 'Female',
            default => $gender ?: null,
        };
    }
}
