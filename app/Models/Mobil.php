<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mobil extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'mobils';
    protected $primaryKey = 'id';
    protected $fillable = [
        'id',
        'user_id',
        'nopolisi',
        'merk',
        'year',
        'model',
        'trim',
        'jenis',
        'body_type',
        'engine',
        'transmission',
        'fuel_type',
        'kapasitas',
        'harga',
        'foto',
        'api_trim_id',
        'api_data'
    ];

    protected $casts = [
        'api_data' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get full car name
     */
    public function getFullNameAttribute(): string
    {
        $parts = array_filter([
            $this->year,
            $this->merk,
            $this->model,
            $this->trim
        ]);

        return implode(' ', $parts) ?: $this->merk;
    }
}
