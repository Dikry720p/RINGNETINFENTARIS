<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionTechnician extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'technician_id',
        'is_submitter',
    ];

    protected function casts(): array
    {
        return [
            'is_submitter' => 'boolean',
        ];
    }

    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    public function technician(): BelongsTo
    {
        return $this->belongsTo(Technician::class);
    }
}
