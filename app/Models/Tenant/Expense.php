<?php

namespace App\Models\Tenant;

use App\Models\UserTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Expense extends Model
{
    protected $table = 'expenses';

    protected $fillable = [
        'user_id',
        'expense_category_id',
        'payment_method_id',
        'amount',
        'note',
        'reference',
        'paid_by',
        'date',
        'type',
        'term',
    ];

    // type: false = normal expense, true = depreciation spread over `term` months
    protected $casts = [
        'type' => 'boolean',
        'term' => 'integer',
    ];

    public function depreciations(): HasMany
    {
        return $this->hasMany(Depreciation::class, 'expense_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(UserTenant::class, 'user_id');
    }
}
