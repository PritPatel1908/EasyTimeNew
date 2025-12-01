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
use App\Models\Location;
use App\Models\Company;
use App\Models\Category;

/**
 * Class Designation
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property int|null $location_id
 * @property int|null $company_id
 * @property int|null $category_id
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
 * @property Company|null $company
 * @property Category|null $category
 * @property Collection|DataPolicy[] $data_policies
 *
 * @package App\Models
 */
class Designation extends Model
{
    use CUDby;
    use SoftDeletes;
    protected $table = 'designations';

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
        'company_id' => 'array',
        'category_id' => 'array',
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
        'company_id',
        'category_id',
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

    // Helper methods to get related models from JSON arrays
    public function locations()
    {
        if (!$this->location_id || !is_array($this->location_id)) {
            return collect([]);
        }
        return Location::whereIn('id', $this->location_id)->get();
    }

    public function companies()
    {
        if (!$this->company_id || !is_array($this->company_id)) {
            return collect([]);
        }
        return Company::whereIn('id', $this->company_id)->get();
    }

    public function categories()
    {
        if (!$this->category_id || !is_array($this->category_id)) {
            return collect([]);
        }
        return Category::whereIn('id', $this->category_id)->get();
    }

    public function data_policies()
    {
        return $this->belongsToMany(DataPolicy::class)
            ->withPivot('id')
            ->withTimestamps();
    }
}
