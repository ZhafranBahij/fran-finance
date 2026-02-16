<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChartOfAccount extends Model
{
    /** @use HasFactory<\Database\Factories\ChartOfAccountFactory> */
    use HasFactory;
    use SoftDeletes;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (auth()->check() && !$model->created_by_id) {
                $model->created_by_id = auth()->id();
            }
            if (empty($model->code)) {
                $model->code = static::generateCode($model->coa_category_id);
            }
        });

        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by_id = auth()->id();
            }
            if ($model->isDirty('coa_category_id') && empty($model->code)) {
                $model->code = static::generateCode($model->coa_category_id);
            }
        });
    }

    public static function generateCode($categoryId = null)
    {
        if (!$categoryId) {
            return null;
        }

        $category = ChartOfAccountCategory::withTrashed()->find($categoryId);
        if (!$category || !$category->code) {
            return null;
        }

        $prefix = $category->code;
        
        // Count all records including soft deleted ones with the same category
        $count = static::withTrashed()
            ->where('coa_category_id', $categoryId)
            ->count();

        // Start from 001, pad with 3 zeros
        $nextNumber = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        return $prefix . $nextNumber;
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    public function coaCategory(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccountCategory::class, 'coa_category_id');
    }
}
