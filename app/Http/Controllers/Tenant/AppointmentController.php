<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Appointment;
use App\Models\Tenant\Reception;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    /**
     * Store a newly created appointment for the visit.
     */
    public function store(Request $request, Reception $reception): RedirectResponse
    {
        authorizePermission('appointment:create');

        $validated = $this->validateAppointment($request);

        $start = Carbon::parse($validated['start']);
        $end = isset($validated['duration']) && $validated['duration'] !== null && $validated['duration'] !== ''
            ? $start->copy()->addMinutes((int) $validated['duration'])
            : null;

        Appointment::create([
            'doctor_id' => $validated['doctor_id'],
            'patient_id' => $reception->patient_id,
            'medical_history_id' => $reception->invoice_id,
            'status' => (int) $validated['status'],
            'title' => $validated['title'],
            'start' => $start,
            'end' => $end,
            'description' => $validated['description'] ?? null,
        ]);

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

        $start = Carbon::parse($validated['start']);
        $end = isset($validated['duration']) && $validated['duration'] !== null && $validated['duration'] !== ''
            ? $start->copy()->addMinutes((int) $validated['duration'])
            : null;

        $appointment->update([
            'doctor_id' => $validated['doctor_id'],
            'status' => (int) $validated['status'],
            'title' => $validated['title'],
            'start' => $start,
            'end' => $end,
            'description' => $validated['description'] ?? null,
        ]);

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
     * Validate appointment request payload.
     */
    protected function validateAppointment(Request $request): array
    {
        $validStatuses = implode(',', array_keys(Appointment::statusConf()));

        return $request->validate([
            'doctor_id' => ['required', 'integer', 'exists:doctors,id'],
            'status' => ['required', 'integer', "in:{$validStatuses}"],
            'title' => ['required', 'string', 'max:255'],
            'start' => ['required', 'date'],
            'duration' => ['nullable', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);
    }
}
