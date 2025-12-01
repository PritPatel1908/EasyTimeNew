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
 * Class Company
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property int $status
 * @property string|null $email
 * @property string|null $deleted_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $logo_path
 *
 * @property User|null $user
 * @property Collection|Location[] $location
 * @property Collection|DataPolicy[] $data_policies
 * @property Collection|Company[] $Companies
 * @property Collection|Shift[] $shifts
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Company extends Model
{
    use SoftDeletes;
    use CUDby;
    protected $table = 'companies';

    protected static function booted(): void
    {
        static::addGlobalScope(new DataPolicyFilter);
        
        // Add global scope to exclude deleted records
        static::addGlobalScope('notDeleted', function ($builder) {
            $builder->where('is_deleted', false);
        });
    }

    protected $casts = [
        'created_by' => 'int',
        'updated_by' => 'int',
        'status' => 'int',
        'deleted_by' => 'int',
        'is_deleted' => 'boolean'
    ];

    protected $fillable = [
        'name',
        'code',
        'email',
        'status',
        'logo_path',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_deleted'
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
        return $this->belongsToMany(Location::class, 'company_locations')
            ->withPivot('id')
            ->withTimestamps();
    }

    public function data_policies()
    {
        return $this->belongsToMany(DataPolicy::class, 'data_policy_company')
            ->withPivot('id')
            ->withTimestamps();
    }

    public function Companies()
    {
        return $this->hasMany(Company::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
