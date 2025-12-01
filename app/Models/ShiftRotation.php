<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Traits\CUDby;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class ShiftRotation
 *
 * @property int $id
 * @property string $code
 * @property bool $skip_days_on_month_end
 * @property bool $skip_days_on_year_end
 * @property bool $shift_status
 * @property int $status
 * @property string|null $deleted_at
 * @property Carbon|null $rejoin_date
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property User|null $user
 * @property Collection|RotationValue[] $rotation_values
 * @property Collection|User[] $users
 * @property Collection|ShiftChange[] $shift_change
 * @property Collection|RotationMuster[] $rotation_musters
 *
 * @package App\Models
 */
class ShiftRotation extends Model
{
    use SoftDeletes;
    use CUDby;
    protected $table = 'shift_rotations';

    protected static function booted(): void
    {
        static::addGlobalScope('notDeleted', function (Builder $builder) {
            $builder->where('is_deleted', false);
        });
    }

    protected $casts = [
        'skip_days_on_month_end' => 'bool',
        'skip_days_on_year_end' => 'bool',
        'start_date' => 'datetime',
        'shift_status' => 'bool',
        'status' => 'int',
        'is_deleted' => 'boolean',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int'
    ];

    protected $fillable = [
        'code',
        'skip_days_on_month_end',
        'skip_days_on_year_end',
        'start_date',
        'shift_status',
        'status',
        'is_deleted',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }

    // public function user()
    // {
    // 	return $this->belongsTo(User::class);
    // }

    public function rotation_values()
    {
        return $this->hasMany(RotationValue::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function shift_change()
    {
        return $this->hasMany(ShiftChange::class);
    }

    public function rotation_musters()
    {
        return $this->hasMany(RotationMuster::class);
    }
}
