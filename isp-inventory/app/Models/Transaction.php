<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'status',
        'team_name',
        'client_ip',
        'notes',
        'transacted_at',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'transacted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function technicians(): BelongsToMany
    {
        return $this->belongsToMany(Technician::class, 'transaction_technicians')
            ->withPivot('is_submitter')
            ->withTimestamps();
    }

    public function transactionTechnicians(): HasMany
    {
        return $this->hasMany(TransactionTechnician::class);
    }

    public function toolLoanDetails(): HasMany
    {
        return $this->hasMany(ToolLoanDetail::class);
    }

    public function toolReturnDetails(): HasMany
    {
        return $this->hasMany(ToolReturnDetail::class);
    }

    public function materialOutboundDetails(): HasMany
    {
        return $this->hasMany(MaterialOutboundDetail::class);
    }

    public function logs(): HasMany
    {
        return $this->hasMany(TransactionLog::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function scopeOutbound(Builder $query): Builder
    {
        return $query->where('type', 'outbound');
    }

    public function scopeReturns(Builder $query): Builder
    {
        return $query->where('type', 'return');
    }

    public function scopeToday(Builder $query): Builder
    {
        return $query->whereDate('transacted_at', today());
    }

    public function scopePendingVerification(Builder $query): Builder
    {
        return $query->where('status', 'pending_verification');
    }
}
