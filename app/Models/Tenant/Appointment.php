<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    use HasFactory;

    const REQUESTED = 0;
    const SCHEDULED = 1;
    const COMPLETED = 2;
    const CANCELED  = 3;

    protected $table = 'appointments';

    protected $fillable = [
        'title',
        'description',
        'start',
        'end',
        'status',
        'doctor_id',
        'patient_id',
        'medical_history_id',
        'reception_id'
    ];

    protected $casts = [
        'start' => 'datetime',
        'end' => 'datetime',
        'status' => 'integer',
        'doctor_id' => 'integer',
        'patient_id' => 'integer',
        'medical_history_id' => 'integer',
        'reception_id' => 'integer',
    ];

    protected $appends = [
        'duration',
        'status_label',
        'status_color',
        'doctor_name',
    ];

    /**
     * Statuse Config
     * @return array
     */
    public static function statusConf()
    {
        return [
            self::REQUESTED => ['default', 'Requested'],
            self::SCHEDULED => ['warning', 'Scheduled'],
            self::COMPLETED => ['success', 'Completed'],
            self::CANCELED  => ['danger', 'Canceled'],
        ];
    }

    /**
     * List all status
     * @return \Illuminate\Support\Collection
     */
    public static function statusLists()
    {
        return collect(self::statusConf())->map(function ($item) {
            return function_exists('lang') ? lang($item[1]) : $item[1];
        });
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class, 'patient_id');
    }

    public function medicalHistory(): BelongsTo
    {
        return $this->belongsTo(MedicalHistory::class, 'medical_history_id');
    }

    public function getDurationAttribute(): ?int
    {
        if ($this->start && $this->end) {
            return (int) $this->start->diffInMinutes($this->end);
        }

        return null;
    }

    public function getStatusLabelAttribute(): string
    {
        $conf = self::statusConf();

        return $conf[$this->status][1] ?? 'Requested';
    }

    public function getStatusColorAttribute(): string
    {
        $conf = self::statusConf();

        return $conf[$this->status][0] ?? 'default';
    }

    public function getDoctorNameAttribute(): string
    {
        if ($this->relationLoaded('doctor') && $this->doctor) {
            return $this->doctor->full_name ?: ($this->doctor->user?->name ?? '');
        }

        return '';
    }
    public function reception(): BelongsTo
    {
        return $this->belongsTo(Reception::class, 'reception_id');
    }
}
