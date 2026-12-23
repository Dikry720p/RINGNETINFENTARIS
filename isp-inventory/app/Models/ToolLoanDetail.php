<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ToolLoanDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'tool_id',
        'borrowed_qty',
        'returned_qty',
        'condition_on_loan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_qty' => 'integer',
            'returned_qty' => 'integer',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function tool(): BelongsTo
    {
        return $this->belongsTo(Tool::class);
    }

    public function returnDetails(): HasMany
    {
        return $this->hasMany(ToolReturnDetail::class);
    }

    public function getRemainingQtyAttribute(): int
    {
        return max(0, $this->borrowed_qty - $this->returned_qty);
    }

    public function scopeUnreturned(Builder $query): Builder
    {
        return $query->whereColumn('returned_qty', '<', 'borrowed_qty');
    }
}
