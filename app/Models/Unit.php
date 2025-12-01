<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use App\Traits\CUDby;
use App\Models\Scopes\DataPolicyFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Unit
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property int|null $location_id
 * @property int $status
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property User|null $user
 * @property Location|null $location
 * @property Collection|DataPolicy[] $data_policies
 *
 * @package App\Models
 */
class Unit extends Model
{
    use CUDby;
    use SoftDeletes;
    protected $table = 'units';

    protected static function booted(): void
    {
        static::addGlobalScope(new DataPolicyFilter);

        // Add global scope to exclude deleted records
        static::addGlobalScope('notDeleted', function ($builder) {
            $builder->where('is_deleted', false);
        });
    }

    protected $casts = [
        'location_id' => 'array',
        'status' => 'int',
        'is_deleted' => 'boolean',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int'
    ];

    protected $fillable = [
        'name',
        'code',
        'location_id',
        'status',
        'is_deleted',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    public function user()
    {
        return $this->hasMany(User::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function locations()
    {
        return $this->belongsToMany(Location::class, 'location_units')
            ->withPivot('id')
            ->withTimestamps();
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function data_policies()
    {
        return $this->belongsToMany(DataPolicy::class)
            ->withPivot('id')
            ->withTimestamps();
    }
}
