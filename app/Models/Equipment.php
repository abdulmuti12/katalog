<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Equipment extends Model
{
    protected $table = 'equipment';

    protected $fillable = ['code', 'name', 'category_id', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'category_id' => 'integer'];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
