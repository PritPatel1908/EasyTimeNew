<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryOvertimeSlab extends Model
{
    protected $table = 'category_overtime_slabs';

    protected $casts = [
        'category_id' => 'int',
        'decimal_value' => 'decimal:2',
    ];

    protected $fillable = [
        'category_id',
        'value_from',
        'value_to',
        'head_value',
        'decimal_value'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
