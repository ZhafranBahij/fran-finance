<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;

    protected $casts = [
        'date' => 'date',
    ];

    public function transactionDetails(): HasMany
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check() && !$model->created_by_id) {
                $model->created_by_id = auth()->id();
            }
            if (auth()->check() && !$model->updated_by_id) {
                $model->updated_by_id = auth()->id();
            }
            if (empty($model->number_transaction)) {
                $model->number_transaction = static::generateTransactionNumber();
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by_id = auth()->id();
            }
        });
    }

    public static function generateTransactionNumber()
    {
        $currentMonth = now()->format('Y-m');
        $prefix = 'TR-' . $currentMonth . '-';
        
        // Count all records including soft deleted ones for current month
        $count = static::withTrashed()
            ->where('number_transaction', 'like', $prefix . '%')
            ->count();

        // Pad with 4 zeros to make 4-digit number
        $nextNumber = str_pad($count + 1, 4, '0', STR_PAD_LEFT);

        return $prefix . $nextNumber;
    }
}
