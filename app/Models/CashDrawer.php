<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CashDrawer extends Model
{
    protected $fillable = [
        'user_id',
        'date',
        'opening_balance',
        'closing_balance',
        'status',
        'notes',
        'closed_at',
    ];

    protected $casts = [
        'date' => 'date',
        'opening_balance' => 'integer',
        'closing_balance' => 'integer',
        'closed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(CashTransaction::class);
    }
}
