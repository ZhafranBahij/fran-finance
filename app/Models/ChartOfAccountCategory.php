<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChartOfAccountCategory extends Model
{
    /** @use HasFactory<\Database\Factories\ChartOfAccountCategoryFactory> */
    use HasFactory;
    use SoftDeletes;

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->code)) {
                $model->code = static::generateCode($model->parent_id);
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('parent_id') && empty($model->code)) {
                $model->code = static::generateCode($model->parent_id);
            }
        });
    }

    public static function generateCode($parentId = null)
    {
        $prefix = '';
        $parentCode = null;
        
        if ($parentId) {
            $parent = static::withTrashed()->find($parentId);
            if ($parent && $parent->code) {
                $prefix = $parent->code . '-';
            }
            $parentCode = $parent->code;
        }
        
        // Count all records including soft deleted ones with the same parent
        $count = static::withTrashed()
            ->where('parent_id', $parentId)
            ->count();

        // Start from Parent * 100 + 1 for child categories, 1 for root categories
        $startNumber = $parentId ? $parentCode * 100 + 1 : 1;
        $nextNumber = $startNumber + $count;

        return $prefix . $nextNumber;
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccountCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ChartOfAccountCategory::class, 'parent_id');
    }
}
