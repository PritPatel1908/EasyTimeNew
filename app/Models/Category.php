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
 * Class Category
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property string|null $email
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
 * @property Collection|Location[] $location
 * @property Collection|DataPolicy[] $data_policies
 * @property Collection|SubCategory[] $sub_categories
 * @property Collection|Holiday[] $holidays
 * @property Collection|User[] $users
 *
 * @package App\Models
 */
class Category extends Model
{
    use SoftDeletes;
    use CUDby;
    protected $table = 'categories';

    protected static function booted(): void
    {
        static::addGlobalScope(new DataPolicyFilter);
        // Align with Departments: hide soft-deleted via boolean is_deleted by default
        static::addGlobalScope('notDeleted', function ($builder) {
            $builder->where('is_deleted', false);
        });
    }

    protected $casts = [
        'location_id' => 'array',
        'company_id' => 'array',
        'status' => 'int',
        'is_deleted' => 'boolean',
        'is_week_off_paid' => 'bool',
        'is_holiday_paid' => 'bool',
        'single_punch_allowed_present' => 'bool',
        'single_punch_allowed_half_day' => 'bool',
        'max_short_leave_minutes_per_month' => 'int',
        'max_short_leave_minutes_per_application' => 'int',
        'max_occurance_of_short_leave_in_month' => 'int',
        'advance_short_leave_application' => 'int',
        'is_eligible_for_c_off' => 'bool',
        'c_off_lapse_in_days' => 'int',
        'backdated_day_limit' => 'int',
        'advance_day_limit' => 'int',
        'maximum_accumulation' => 'int',
        'maximum_request_in_a_month' => 'int',
        'maximum_request_in_a_year' => 'int',
        'leave_type_id' => 'array',
        'min_avail' => 'decimal:2',
        'max_avail' => 'decimal:2',
        'allow_halfday_c_off' => 'bool',
        'allow_backdated_leave' => 'bool',
        'skip_overtime' => 'datetime',
        'need_approval_for_overtime' => 'bool',
        'regular_ot_on_wo' => 'bool',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int'
    ];

    protected $fillable = [
        'name',
        'code',
        'email',
        'location_id',
        'company_id',
        'is_deleted',
        'is_week_off_paid',
        'is_holiday_paid',
        'single_punch_allowed_present',
        'single_punch_allowed_half_day',
        'max_short_leave_minutes_per_month',
        'max_short_leave_minutes_per_application',
        'max_occurance_of_short_leave_in_month',
        'advance_short_leave_application',
        'is_eligible_for_c_off',
        'c_off_lapse_in_days',
        'allow_halfday_c_off',
        'allow_backdated_leave',
        'backdated_day_limit',
        'advance_day_limit',
        'maximum_accumulation',
        'maximum_request_in_a_month',
        'maximum_request_in_a_year',
        'leave_type_id',
        'min_avail',
        'max_avail',
        'status',
        'skip_overtime',
        'need_approval_for_overtime',
        'regular_ot_on_wo',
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

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function data_policies()
    {
        return $this->belongsToMany(DataPolicy::class, 'data_policy_category')
            ->withPivot('id')
            ->withTimestamps();
    }

    public function sub_categories()
    {
        return $this->hasMany(SubCategory::class);
    }

    public function holidays()
    {
        return $this->belongsToMany(Holiday::class)
            ->withPivot('id')
            ->withTimestamps();
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    // public function leave_clubbed()
    // {
    //     return $this->(LeaveClubbed::class);
    // }

    public function c_off_against_wo_hl_slabs()
    {
        return $this->hasMany(CoffAgainstWoHlSlab::class);
    }

    public function overtime_slabs()
    {
        return $this->hasMany(CategoryOvertimeSlab::class);
    }
}
