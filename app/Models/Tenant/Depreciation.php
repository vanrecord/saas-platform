<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One monthly instalment of a depreciated expense.
 */
class Depreciation extends Model
{
    protected $table = 'depreciations';

    protected $fillable = [
        'expense_id',
        'amount',
        'depre_at',
    ];

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class, 'expense_id');
    }
}
