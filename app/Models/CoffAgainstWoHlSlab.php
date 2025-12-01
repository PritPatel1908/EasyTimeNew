<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use App\Traits\CUDby;
use App\Models\Scopes\DataPolicyFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class c_off_against_wo_hl_slabs
 *
 * @property int $id
 * @property int $credit_days
 * @property int|null $category_id
 *
 * @property Category|null $category
 *
 * @package App\Models
 */
class CoffAgainstWoHlSlab extends Model
{
    protected $table = 'c_off_against_wo_hl_slabs';

    protected $casts = [
        'category_id' => 'int',
        'credit_days' => 'decimal:2',
        'from_time' => 'datetime',
        'to_time' => 'datetime',
    ];

    protected $fillable = [
        'category_id',
        'credit_days',
        'from_time',
        'to_time'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
