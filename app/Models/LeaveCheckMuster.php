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
 * Class LeaveCheckMuster
 *
 * @property int $id
 * @property int $user_id
 * @property bool|null $is_checked
 * @property Carbon|null $check_date
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property User|null $user
 *
 * @package App\Models
 */
class LeaveCheckMuster extends Model
{
    protected $table = 'leave_check_musters';

    protected $casts = [
        'user_id' => 'int',
        'check_date' => 'date',
    ];

    protected $fillable = [
        'user_id',
        'check_date',
        'is_checked',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
