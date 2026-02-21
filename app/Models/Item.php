<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Item extends Model
{
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'id',
        'name',
        'category',
        'unit',
        'minimum_stock',
        'default_storage_id',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (!$model->id) {
                $model->id = (string) Str::uuid();
            }
        });
    }

    // RELATIONS

    public function batches()
    {
        return $this->hasMany(Batch::class);
    }

    public function defaultStorage()
    {
        return $this->belongsTo(Storage::class, 'default_storage_id');
    }
}
