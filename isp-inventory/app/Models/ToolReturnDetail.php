<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ToolReturnDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'tool_loan_detail_id',
        'tool_id',
        'returned_qty',
        'condition_on_return',
        'verification_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'returned_qty' => 'integer',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function loanDetail(): BelongsTo
    {
        return $this->belongsTo(ToolLoanDetail::class, 'tool_loan_detail_id');
    }

    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    public function scopePendingVerification(Builder $query): Builder
    {
        return $query->where('verification_status', 'pending');
    }
}
