<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Batch extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'item_id',
        'lot_number',
        'received_qty',
        'remaining_qty',
        'expiry_date',
        'storage_id',
    ];

    protected $casts = [
        'expiry_date' => 'date',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });

        static::creating(function ($batch) {
            if (is_null($batch->remaining_qty)) {
                $batch->remaining_qty = $batch->qty;
            }
        });
    }

    // RELATIONS

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function storage()
    {
        return $this->belongsTo(Storage::class);
    }

    public function usages()
    {
        return $this->hasMany(UsageLog::class);
    }
}