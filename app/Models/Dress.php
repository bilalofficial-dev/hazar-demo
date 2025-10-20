<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dress extends Model
{
    use HasFactory;
      protected $fillable = [
        'customer_id',
        'code',
        'name',
        'description',
        'color',
        'fabric',
        'style',
        'measurements'
    ];

    protected $casts = [
        'measurements' => 'array'
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
