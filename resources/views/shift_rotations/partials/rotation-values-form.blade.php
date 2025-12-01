<hr class="my-4">

<div class="rotation-values-wrapper">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Rotation Values</h6>
            <button type="button" class="btn btn-sm btn-primary" id="add-rotation-row">
                <i class="ti ti-plus me-1"></i>Add Shift
            </button>
        </div>
        <div class="card-body">
            <p class="text-muted small mb-3">Define the rotation order by selecting shifts and specifying the number of days each shift stays active.</p>
            <div id="rotation-values-container">
                @foreach($rotationValues as $index => $value)
                    <div class="card mb-3 rotation-value-row" data-index="{{ $index }}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 rotation-value-number">Shift {{ $loop->iteration }}</h6>
                                <button type="button" class="btn btn-sm btn-danger remove-rotation-row">
                                    <i class="ti ti-trash me-1"></i>Remove
                                </button>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Shift <span class="text-danger">*</span></label>
                                        <select class="form-select rotation-shift-select" name="rotation_values[{{ $index }}][shift_id]" required>
                                            <option value="">Select shift</option>
                                            @foreach($shifts as $shift)
                                                <option value="{{ $shift->id }}" {{ (string)($value['shift_id'] ?? '') === (string) $shift->id ? 'selected' : '' }}>
                                                    {{ $shift->name }} ({{ $shift->code }})
                                                </option>
                                            @endforeach
                                        </select>
                                        @error("rotation_values.$index.shift_id")
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Days <span class="text-danger">*</span></label>
                                        <input type="number" min="1" class="form-control rotation-days-input" name="rotation_values[{{ $index }}][days]"
                                               value="{{ $value['days'] ?? '' }}" placeholder="e.g., 7" required>
                                        @error("rotation_values.$index.days")
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <small class="text-muted d-block mt-2">Shifts repeat in the order shown above. Add as many shifts as needed to complete the rotation.</small>
        </div>
    </div>
</div>

@push('scripts')
<script>
    (function() {
        // Prevent duplicate initialization
        if (window.rotationValuesInitialized) {
            return;
        }
        window.rotationValuesInitialized = true;

        $(document).ready(function() {
            const container = $('#rotation-values-container');
            const addRowButton = $('#add-rotation-row');
            const shiftOptions = @json($shiftsJson ?? []);
            let rotationRowIndex = {{ count($rotationValues) }};
            const minRows = 1;

            function buildShiftOptions(selectedId = '') {
                let options = '<option value="">Select shift</option>';
                shiftOptions.forEach(function(option) {
                    const isSelected = String(option.id) === String(selectedId) ? 'selected' : '';
                    options += `<option value="${option.id}" ${isSelected}>${option.name} (${option.code})</option>`;
                });
                return options;
            }

            function addRotationRow(data = {}) {
                const index = rotationRowIndex++;
                const shiftId = data.shift_id || '';
                const days = data.days || '';

                const rowHtml = `
                    <div class="card mb-3 rotation-value-row" data-index="${index}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 rotation-value-number">Shift ${index + 1}</h6>
                                <button type="button" class="btn btn-sm btn-danger remove-rotation-row">
                                    <i class="ti ti-trash me-1"></i>Remove
                                </button>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Shift <span class="text-danger">*</span></label>
                                        <select class="form-select rotation-shift-select" name="rotation_values[${index}][shift_id]" required>
                                            ${buildShiftOptions(shiftId)}
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Days <span class="text-danger">*</span></label>
                                        <input type="number" min="1" class="form-control rotation-days-input" name="rotation_values[${index}][days]" value="${days}" placeholder="e.g., 7" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                container.append(rowHtml);
                reSequenceRotationValues();
                toggleRemoveButtons();
            }

            function reSequenceRotationValues() {
                $('.rotation-value-row').each(function(rowIndex) {
                    $(this).attr('data-index', rowIndex);
                    $(this).find('.rotation-value-number').text(`Shift ${rowIndex + 1}`);
                    $(this).find('.rotation-shift-select').attr('name', `rotation_values[${rowIndex}][shift_id]`);
                    $(this).find('.rotation-days-input').attr('name', `rotation_values[${rowIndex}][days]`);
                });
            }

            function toggleRemoveButtons() {
                const rows = $('.rotation-value-row');
                const disableRemoval = rows.length <= minRows;
                rows.each(function() {
                    const button = $(this).find('.remove-rotation-row');
                    button.prop('disabled', disableRemoval);
                    if (disableRemoval) {
                        button.addClass('text-muted');
                    } else {
                        button.removeClass('text-muted');
                    }
                });
            }

            // Add row button
            addRowButton.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                addRotationRow();
            });

            // Remove row button (event delegation)
            $(document).on('click', '.remove-rotation-row', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const rows = $('.rotation-value-row');
                if (rows.length <= minRows) {
                    return;
                }

                $(this).closest('.rotation-value-row').remove();
                reSequenceRotationValues();
                toggleRemoveButtons();
            });

            // Initialize
            const existingRows = $('.rotation-value-row');
            if (existingRows.length === 0) {
                addRotationRow();
            } else {
                reSequenceRotationValues();
                toggleRemoveButtons();
            }
        });
    })();
</script>
@endpush
