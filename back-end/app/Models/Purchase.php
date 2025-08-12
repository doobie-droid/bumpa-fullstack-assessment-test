<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Purchase extends Model
{
    /** @use HasFactory<\Database\Factories\PurchaseFactory> */
    use HasFactory;
    use HasUuids;
     protected $guarded = ['id'];

    protected $dates = ['purchased_at'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
