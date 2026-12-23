<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'category_id',
        'unit',
        'stock_qty',
        'min_stock_qty',
        'requires_serial',
        'is_active',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'stock_qty' => 'decimal:2',
            'min_stock_qty' => 'decimal:2',
            'requires_serial' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function outboundDetails(): HasMany
    {
        return $this->hasMany(MaterialOutboundDetail::class);
    }

    public function stockInDetails(): HasMany
    {
        return $this->hasMany(StockInDetail::class);
    }

    public function serials(): HasMany
    {
        return $this->hasMany(MaterialSerial::class);
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock(Builder $query): Builder
    {
        return $query->active()->whereColumn('stock_qty', '<=', 'min_stock_qty');
    }
}
