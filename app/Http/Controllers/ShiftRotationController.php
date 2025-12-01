<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\RotationValue;
use App\Models\Shift;
use App\Models\ShiftRotation;
use App\Traits\AuditLogTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShiftRotationController extends Controller
{
    use AuditLogTrait;

    /**
     * Display a listing of the shift rotations.
     */
    public function index(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $query = ShiftRotation::with(['createdBy', 'updatedBy', 'deletedBy'])
            ->withCount('rotation_values');

        if ($request->has('include_deleted') && $request->include_deleted === 'true') {
            $query = $query->withoutGlobalScope('notDeleted')->withTrashed();
        }

        $shiftRotations = $query->orderBy('created_at', 'desc')->get();

        $minCreatedDate = ShiftRotation::withoutGlobalScope('notDeleted')->withTrashed()->min('created_at');
        $defaultStartDate = $minCreatedDate ? Carbon::parse($minCreatedDate) : Carbon::now();
        $defaultEndDate = Carbon::now();

        return view('shift_rotations.index', compact('shiftRotations', 'defaultStartDate', 'defaultEndDate'));
    }

    /**
     * Show the form for creating a new shift rotation.
     */
    public function create()
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $shifts = Shift::where('status', 1)->orderBy('name')->get();
        $shiftsJson = $shifts->map(function($shift) {
            return [
                'id' => $shift->id,
                'name' => $shift->name,
                'code' => $shift->code,
            ];
        })->values();

        $rotationValues = session('cloned_data.rotation_values', []);

        return view('shift_rotations.create', compact('shifts', 'shiftsJson', 'rotationValues'));
    }

    /**
     * Show the form for cloning an existing shift rotation.
     */
    public function clone($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $rotation = ShiftRotation::with('rotation_values.shift')->findOrFail($id);
        $shifts = Shift::where('status', 1)->orderBy('name')->get();

        $rotationValues = $rotation->rotation_values->map(function ($value) {
            return [
                'shift_id' => $value->shift_id,
                'days' => $value->days,
            ];
        })->toArray();

        request()->session()->flash('cloned_data', [
            'code' => $rotation->code . '_copy',
            'skip_days_on_month_end' => $rotation->skip_days_on_month_end,
            'skip_days_on_year_end' => $rotation->skip_days_on_year_end,
            'start_date' => $rotation->start_date ? $rotation->start_date->format('Y-m-d') : null,
            'shift_status' => $rotation->shift_status,
            'rotation_values' => $rotationValues,
        ]);

        $shiftsJson = $shifts->map(function($shift) {
            return [
                'id' => $shift->id,
                'name' => $shift->name,
                'code' => $shift->code,
            ];
        })->values();

        return view('shift_rotations.create', compact('shifts', 'shiftsJson'));
    }

    /**
     * Store a newly created shift rotation in storage.
     */
    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $request->validate([
            'code' => 'required|string|max:255|unique:shift_rotations,code',
            'start_date' => 'nullable|date',
            'skip_days_on_month_end' => 'nullable|boolean',
            'skip_days_on_year_end' => 'nullable|boolean',
            'shift_status' => 'required|in:0,1',
            'rotation_values' => 'required|array|min:1',
            'rotation_values.*.shift_id' => 'required|exists:shifts,id',
            'rotation_values.*.days' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $rotation = ShiftRotation::create([
                'code' => $request->code,
                'start_date' => $request->start_date ? Carbon::parse($request->start_date) : null,
                'skip_days_on_month_end' => $request->boolean('skip_days_on_month_end'),
                'skip_days_on_year_end' => $request->boolean('skip_days_on_year_end'),
                'shift_status' => $request->shift_status == '1',
                'is_deleted' => false,
                'created_by' => Auth::id(),
            ]);

            // Create rotation values
            foreach ($request->rotation_values as $value) {
                RotationValue::create([
                    'shift_rotation_id' => $rotation->id,
                    'shift_id' => $value['shift_id'],
                    'days' => $value['days'],
                ]);
            }

            DB::commit();

            $rotation->load(['createdBy', 'rotation_values.shift']);

            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Shift rotation created',
                'event' => 'created',
                'subject_type' => get_class($rotation),
                'subject_id' => $rotation->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'shift_rotation' => $this->getShiftRotationData($rotation),
                    'rotation_values' => $this->getRotationValuesData($rotation->rotation_values),
                    'created_by' => $this->getUserData($rotation->createdBy),
                    'ip_address' => $this->getRealIpAddress($request),
                    'user_agent' => $request->userAgent(),
                ],
            ]);

            return redirect()->route('shift-rotations')->with('success', 'Shift rotation created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => 'Error creating shift rotation: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified shift rotation.
     */
    public function show($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $rotation = ShiftRotation::withoutGlobalScope('notDeleted')
            ->with(['rotation_values.shift', 'createdBy', 'updatedBy', 'deletedBy'])
            ->withTrashed()
            ->findOrFail($id);

        return view('shift_rotations.show', compact('rotation'));
    }

    /**
     * Show the form for editing the specified shift rotation.
     */
    public function edit($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $rotation = ShiftRotation::withoutGlobalScope('notDeleted')
            ->with(['rotation_values.shift', 'createdBy', 'updatedBy'])
            ->withTrashed()
            ->findOrFail($id);

        $shifts = Shift::where('status', 1)->orderBy('name')->get();
        $shiftsJson = $shifts->map(function($shift) {
            return [
                'id' => $shift->id,
                'name' => $shift->name,
                'code' => $shift->code,
            ];
        })->values();

        $rotationValues = $rotation->rotation_values->map(function($value) {
            return [
                'shift_id' => $value->shift_id,
                'days' => $value->days,
            ];
        })->toArray();

        return view('shift_rotations.edit', compact('rotation', 'shifts', 'shiftsJson', 'rotationValues'));
    }

    /**
     * Update the specified shift rotation in storage.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $rotation = ShiftRotation::withoutGlobalScope('notDeleted')
            ->with(['rotation_values.shift', 'createdBy', 'updatedBy'])
            ->withTrashed()
            ->findOrFail($id);

        $oldRotationData = $this->getShiftRotationData($rotation);
        $oldValuesData = $this->getRotationValuesData($rotation->rotation_values);

        $request->validate([
            'code' => 'required|string|max:255|unique:shift_rotations,code,' . $id,
            'start_date' => 'nullable|date',
            'skip_days_on_month_end' => 'nullable|boolean',
            'skip_days_on_year_end' => 'nullable|boolean',
            'shift_status' => 'required|in:0,1',
            'rotation_values' => 'required|array|min:1',
            'rotation_values.*.shift_id' => 'required|exists:shifts,id',
            'rotation_values.*.days' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $rotation->update([
                'code' => $request->code,
                'start_date' => $request->start_date ? Carbon::parse($request->start_date) : null,
                'skip_days_on_month_end' => $request->boolean('skip_days_on_month_end'),
                'skip_days_on_year_end' => $request->boolean('skip_days_on_year_end'),
                'shift_status' => $request->shift_status == '1',
                'updated_by' => Auth::id(),
            ]);

            // Delete existing rotation values
            $rotation->rotation_values()->delete();

            // Create new rotation values
            foreach ($request->rotation_values as $value) {
                RotationValue::create([
                    'shift_rotation_id' => $rotation->id,
                    'shift_id' => $value['shift_id'],
                    'days' => $value['days'],
                ]);
            }

            DB::commit();

            $rotation->refresh();
            $rotation->load(['rotation_values.shift', 'createdBy', 'updatedBy']);

            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Shift rotation updated',
                'event' => 'updated',
                'subject_type' => get_class($rotation),
                'subject_id' => $rotation->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'old' => [
                        'shift_rotation' => $oldRotationData,
                        'rotation_values' => $oldValuesData,
                    ],
                    'new' => [
                        'shift_rotation' => $this->getShiftRotationData($rotation),
                        'rotation_values' => $this->getRotationValuesData($rotation->rotation_values),
                        'updated_by' => $this->getUserData($rotation->updatedBy),
                    ],
                    'ip_address' => $this->getRealIpAddress($request),
                    'user_agent' => $request->userAgent(),
                ],
            ]);

            return redirect()->route('shift-rotations')->with('success', 'Shift rotation updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => 'Error updating shift rotation: ' . $e->getMessage()]);
        }
    }

    /**
     * Soft delete the specified shift rotation.
     */
    public function destroy(Request $request, $id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $rotation = ShiftRotation::with(['rotation_values.shift', 'createdBy', 'updatedBy', 'deletedBy'])
                ->withTrashed()
                ->findOrFail($id);

            $rotationData = $this->getShiftRotationData($rotation);
            $valuesData = $this->getRotationValuesData($rotation->rotation_values);

            if (!$rotation->trashed()) {
                $rotation->update([
                    'is_deleted' => true,
                    'deleted_by' => Auth::id(),
                ]);
                $rotation->delete();
            }

            $rotation->refresh();
            $rotation->load('deletedBy');

            ActivityLog::create([
                'log_name' => 'default',
                'description' => 'Shift rotation deleted',
                'event' => 'deleted',
                'subject_type' => get_class($rotation),
                'subject_id' => $rotation->id,
                'causer_type' => get_class(Auth::user()),
                'causer_id' => Auth::id(),
                'properties' => [
                    'shift_rotation' => $rotationData,
                    'rotation_values' => $valuesData,
                    'created_by' => $this->getUserData($rotation->createdBy),
                    'updated_by' => $this->getUserData($rotation->updatedBy),
                    'deleted_by' => $this->getUserData($rotation->deletedBy),
                    'ip_address' => $this->getRealIpAddress($request),
                    'user_agent' => $request->userAgent(),
                ],
            ]);

            return redirect()->route('shift-rotations')->with('success', "Shift rotation '{$rotation->code}' has been deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('shift-rotations')->with('error', 'Error deleting shift rotation: ' . $e->getMessage());
        }
    }

    /**
     * Restore a soft deleted shift rotation.
     */
    public function restore($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $rotation = ShiftRotation::withoutGlobalScope('notDeleted')
            ->withTrashed()
            ->with(['rotation_values.shift', 'createdBy', 'updatedBy'])
            ->findOrFail($id);

        if ($rotation->trashed()) {
            $rotation->update([
                'is_deleted' => false,
                'deleted_by' => null,
            ]);
            $rotation->restore();
        }

        $rotation->refresh();
        $rotation->load(['rotation_values.shift', 'createdBy', 'updatedBy']);

        ActivityLog::create([
            'log_name' => 'default',
            'description' => 'Shift rotation restored',
            'event' => 'restored',
            'subject_type' => get_class($rotation),
            'subject_id' => $rotation->id,
            'causer_type' => get_class(Auth::user()),
            'causer_id' => Auth::id(),
            'properties' => [
                'shift_rotation' => $this->getShiftRotationData($rotation),
                'rotation_values' => $this->getRotationValuesData($rotation->rotation_values),
                'created_by' => $this->getUserData($rotation->createdBy),
                'updated_by' => $this->getUserData($rotation->updatedBy),
                'ip_address' => $this->getRealIpAddress(request()),
                'user_agent' => request()->userAgent(),
            ],
        ]);

        return redirect()->route('shift-rotations')->with('success', "Shift rotation '{$rotation->code}' has been restored successfully.");
    }

    /**
     * Check if shift rotation can be permanently deleted.
     */
    public function checkDependencies($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        $rotation = ShiftRotation::withoutGlobalScope('notDeleted')->withTrashed()->findOrFail($id);

        try {
            $tablesWithRotationId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'shift_rotation_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $dependencies = [];
            $totalDependencies = 0;

            foreach ($tablesWithRotationId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('shift_rotation_id', $id)->count();
                    if ($count > 0) {
                        $dependencies[$table->TABLE_NAME] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                return response()->json([
                    'canDelete' => false,
                    'message' => "This shift rotation is being used in {$totalDependencies} related record(s) and cannot be permanently deleted.",
                ]);
            }

            return response()->json([
                'canDelete' => true,
                'message' => 'Shift rotation can be permanently deleted.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'canDelete' => false,
                'message' => 'Error checking dependencies: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Permanently delete the specified shift rotation.
     */
    public function permanentDelete($id)
    {
        if (!Auth::check()) {
            return redirect('/logout');
        }

        try {
            $rotation = ShiftRotation::withoutGlobalScope('notDeleted')->withTrashed()->findOrFail($id);
            $rotationCode = $rotation->code;

            $tablesWithRotationId = DB::select("
                SELECT TABLE_NAME
                FROM INFORMATION_SCHEMA.COLUMNS
                WHERE COLUMN_NAME = 'shift_rotation_id'
                AND TABLE_SCHEMA = SCHEMA_NAME()
            ");

            $totalDependencies = 0;
            $dependencies = [];

            foreach ($tablesWithRotationId as $table) {
                try {
                    $count = DB::table($table->TABLE_NAME)->where('shift_rotation_id', $id)->count();
                    if ($count > 0) {
                        $dependencies[$table->TABLE_NAME] = $count;
                        $totalDependencies += $count;
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            if ($totalDependencies > 0) {
                return redirect()->route('shift-rotations')->with('error', "Cannot permanently delete shift rotation '{$rotationCode}' as it is still being used in other records.");
            }

            foreach ($tablesWithRotationId as $table) {
                try {
                    DB::table($table->TABLE_NAME)->where('shift_rotation_id', $id)->delete();
                } catch (\Exception $e) {
                    continue;
                }
            }

            $rotation->forceDelete();

            return redirect()->route('shift-rotations')->with('success', "Shift rotation '{$rotationCode}' has been permanently deleted.");
        } catch (\Exception $e) {
            return redirect()->route('shift-rotations')->with('error', 'Error permanently deleting shift rotation: ' . $e->getMessage());
        }
    }

    /**
     * Prepare shift rotation data array for logging.
     */
    protected function getShiftRotationData(ShiftRotation $rotation): array
    {
        return [
            'id' => $rotation->id,
            'code' => $rotation->code,
            'skip_days_on_month_end' => (bool) $rotation->skip_days_on_month_end,
            'skip_days_on_year_end' => (bool) $rotation->skip_days_on_year_end,
            'start_date' => $rotation->start_date ? $rotation->start_date->format('Y-m-d') : null,
            'shift_status' => (bool) $rotation->shift_status,
            'status_text' => $rotation->shift_status ? 'Active' : 'Inactive',
            'is_deleted' => $rotation->trashed(),
            'created_at' => $rotation->created_at ? $rotation->created_at->format('Y-m-d H:i:s') : null,
            'updated_at' => $rotation->updated_at ? $rotation->updated_at->format('Y-m-d H:i:s') : null,
            'deleted_at' => $rotation->deleted_at ? ($rotation->deleted_at instanceof Carbon ? $rotation->deleted_at->format('Y-m-d H:i:s') : $rotation->deleted_at) : null,
        ];
    }

    /**
     * Prepare rotation values data for logging.
     */
    protected function getRotationValuesData($values): array
    {
        if (!$values || $values->isEmpty()) {
            return [];
        }

        return $values->map(function ($value) {
            return [
                'id' => $value->id,
                'shift_id' => $value->shift_id,
                'shift_name' => $value->shift?->name,
                'shift_code' => $value->shift?->code,
                'days' => $value->days,
            ];
        })->toArray();
    }
}
