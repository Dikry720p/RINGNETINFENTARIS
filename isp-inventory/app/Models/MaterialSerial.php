<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialSerial extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'serial_number',
        'mac_address',
        'status',
        'stock_in_detail_id',
        'material_outbound_detail_id',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function stockInDetail(): BelongsTo
    {
        return $this->belongsTo(StockInDetail::class);
    }

    public function outboundDetail(): BelongsTo
    {
        return $this->belongsTo(MaterialOutboundDetail::class, 'material_outbound_detail_id');
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 'available');
    }
}
