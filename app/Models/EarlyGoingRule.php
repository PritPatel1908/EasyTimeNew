<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use App\Traits\CUDby;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class EarlyGoingRule
 *
 * @property int $id
 * @property string $code
 * @property string $description
 * @property int $ignore_early_going_minutes
 * @property int $status
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property User|null $user
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class EarlyGoingRule extends Model
{
    use SoftDeletes;
    use CUDby;
    protected $table = 'early_going_rules';

    protected $casts = [
        'ignore_early_going_minutes' => 'int',
        'status' => 'int',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int'
    ];

    protected $fillable = [
        'code',
        'description',
        'ignore_early_going_minutes',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    // public function user()
    // {
    // 	return $this->belongsTo(User::class);
    // }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
