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
 * Class Department
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string|null $email
 * @property bool $is_deleted
 * @property int $status
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property User|null $user
 * @property Collection|Location[] $locations
 * @property Collection|Company[] $companies
 * @property Collection|DataPolicy[] $data_policies
 * @property Collection|SubDepartment[] $sub_departments
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Department extends Model
{
    use SoftDeletes;
    use CUDby;
    protected $table = 'departments';

    protected static function booted(): void
    {
        static::addGlobalScope(new DataPolicyFilter);

        // Add global scope to exclude deleted records
        static::addGlobalScope('notDeleted', function ($builder) {
            $builder->where('is_deleted', false);
        });
    }

    protected $casts = [
        'is_deleted' => 'boolean',
        'status' => 'int',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int'
    ];

    protected $fillable = [
        'name',
        'code',
        'email',
        'is_deleted',
        'status',
        'created_by',
        'updated_by',
        'deleted_by'
    ];

    // public function user()
    // {
    // 	return $this->belongsTo(User::class);
    // }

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

    public function locations()
    {
        return $this->belongsToMany(Location::class, 'department_locations')
            ->withTimestamps();
    }

    public function companies()
    {
        return $this->belongsToMany(Company::class, 'department_companies')
            ->withTimestamps();
    }

    public function data_policies()
    {
        return $this->belongsToMany(DataPolicy::class)
            ->withPivot('id')
            ->withTimestamps();
    }

    public function sub_departments()
    {
        return $this->hasMany(SubDepartment::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
