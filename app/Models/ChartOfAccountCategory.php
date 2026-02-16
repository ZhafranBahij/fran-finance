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

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ChartOfAccountCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ChartOfAccountCategory::class, 'parent_id');
    }
}
