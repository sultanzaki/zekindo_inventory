<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UsageLog extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'item_id',
        'batch_id',
        'qty',
        'purpose',
        'storage_id',
        'user_id',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
        if (!$model->id) {
            $model->id = (string) Str::uuid();
        }

        // Kurangi stok batch
        $batch = $model->batch;
        $batch->remaining_qty -= $model->qty;
        $batch->save();
    });
    }

    // RELATIONS

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    public function storage()
    {
        return $this->belongsTo(Storage::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}