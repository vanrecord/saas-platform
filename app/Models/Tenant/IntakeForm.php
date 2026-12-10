<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntakeForm extends Model
{
    use HasFactory;

    protected $table = 'intake_forms';

    protected $fillable = [
        'reception_id',
        'description',
        'diagnosis',
        'chief_complaint',
        'past_medical_history',
        'habit',
        'examination',
    ];

    protected $casts = [
        'habit' => 'array',
        'examination' => 'array',
    ];

    public function reception(): BelongsTo
    {
        return $this->belongsTo(Reception::class, 'reception_id');
    }
}
