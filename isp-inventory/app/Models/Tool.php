<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tool extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'category_id',
        'brand',
        'model_type',
        'serial_number',
        'total_qty',
        'available_qty',
        'borrowed_qty',
        'damaged_qty',
        'maintenance_qty',
        'condition',
        'availability_status',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_qty' => 'integer',
            'available_qty' => 'integer',
            'borrowed_qty' => 'integer',
            'damaged_qty' => 'integer',
            'maintenance_qty' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function loanDetails(): HasMany
    {
        return $this->hasMany(ToolLoanDetail::class);
    }

    public function returnDetails(): HasMany
    {
        return $this->hasMany(ToolReturnDetail::class);
    }

    public function stockInDetails(): HasMany
    {
        return $this->hasMany(StockInDetail::class);
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeAvailableForLoan(Builder $query): Builder
    {
        return $query->active()->where('available_qty', '>', 0);
    }

    public function scopeNeedsAttention(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('damaged_qty', '>', 0)
                ->orWhere('maintenance_qty', '>', 0)
                ->orWhereIn('availability_status', ['rusak', 'dalam_perawatan']);
        });
    }
}
