<?php

namespace App\Supports;

use App\Models\Tenant\Patient;

class PatientFilter
{
    /**
     * The patient currently applied in ?filter[patient_id], for showing in the filter box.
     */
    public static function selected(): ?array
    {
        $id = request()->input('filter.patient_id');
        if (!is_numeric($id)) {
            return null;
        }

        $patient = Patient::select('id', 'id_number', 'firstname', 'lastname')->find((int) $id);

        return $patient ? [
            'id' => $patient->id,
            'id_number' => $patient->id_number,
            'full_name' => trim($patient->firstname . ' ' . $patient->lastname),
        ] : null;
    }
}
