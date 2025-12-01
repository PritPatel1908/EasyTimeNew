<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use App\Traits\CUDby;
use App\Models\Scopes\DataPolicyFilter;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Holiday
 *
 * @property int $id
 * @property string $name
 * @property Carbon $date
 * @property string|null $deleted_at
 * @property int $status
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property bool $is_deleted
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 *
 * @property Collection|HolidayCategory[] $holiday_categories
 * @property Collection|Location[] $locations
 * @property Collection|Shift[] $shifts
 * @property Collection|Category[] $categories
 *
 * @package App\Models
 */
class Holiday extends Model
{
    use SoftDeletes;
    use CUDby;
    protected $table = 'holidays';

    protected static function booted(): void
    {
        static::addGlobalScope(new DataPolicyFilter);
        
        // Add global scope to exclude deleted records
        static::addGlobalScope('notDeleted', function ($builder) {
            $builder->where('is_deleted', false);
        });
    }

    protected $casts = [
        'date' => 'datetime',
        'status' => 'int',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
        'is_deleted' => 'boolean'
    ];

    protected $fillable = [
        'name',
        'date',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
        'is_deleted'
    ];

    public function locations()
    {
        return $this->belongsToMany(Location::class, 'holiday_locations')
            ->withPivot('id')
            ->withTimestamps();
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'holiday_categories')
            ->withPivot('id')
            ->withTimestamps();
    }

    public function shifts()
    {
        return $this->belongsToMany(Shift::class, 'holiday_shifts')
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

    public function deletedBy()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
