@php
    $branchScope = old('branch_scope', $defaultBranchScope ?? 'all');
    $selectedBranchIds = collect(old('branch_ids', $defaultBranchIds ?? []))
        ->map(fn ($branchId) => (int) $branchId)
        ->all();
    $currentBranch = $branches->firstWhere('id', Auth::user()->getEffectiveBranchId());
@endphp

<div class="mb-3">
    @if(Auth::user()->isSuperAdmin())
        <label for="branch_scope" class="form-label fw-bold">Event visibility</label>
        <select class="form-select @error('branch_scope') is-invalid @enderror" id="branch_scope" name="branch_scope" required>
            <option value="all" @selected($branchScope === 'all')>All branches</option>
            <option value="selected" @selected($branchScope === 'selected')>Selected branches only</option>
        </select>
        @error('branch_scope')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div id="branch-options" class="border rounded p-3 mt-2" @if($branchScope !== 'selected') hidden @endif>
            <div class="small text-muted mb-2">Select every branch that should see this event.</div>
            <div class="d-grid gap-2" style="max-height: 15rem; overflow-y: auto;">
                @foreach($branches as $branch)
                    <label class="form-check d-flex align-items-center gap-2 mb-0">
                        <input class="form-check-input m-0" type="checkbox" name="branch_ids[]"
                               value="{{ $branch->id }}" @checked(in_array((int) $branch->id, $selectedBranchIds, true))>
                        <span class="form-check-label">{{ $branch->branch_name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        @if($errors->has('branch_ids'))
            <div class="text-danger small mt-1">{{ $errors->first('branch_ids') }}</div>
        @endif
    @else
        <label class="form-label fw-bold">Branch</label>
        @if($currentBranch)
            <div class="form-control-plaintext bg-light p-2 rounded">
                <strong>{{ $currentBranch->branch_name }}</strong>
                <small class="text-muted d-block">This event will be visible only to users from your branch.</small>
            </div>
        @else
            <div class="alert alert-warning mb-0">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Your account is not assigned to a branch. Please contact the system administrator.
            </div>
        @endif
    @endif
</div>

@if(Auth::user()->isSuperAdmin())
    @push('scripts')
    <script>
        (() => {
            const scope = document.getElementById('branch_scope');
            const options = document.getElementById('branch-options');
            if (!scope || !options) return;

            const updateBranchOptions = () => {
                const isSelectedScope = scope.value === 'selected';
                options.hidden = !isSelectedScope;
                options.querySelectorAll('input[name="branch_ids[]"]').forEach((input) => {
                    input.disabled = !isSelectedScope;
                });
            };

            scope.addEventListener('change', updateBranchOptions);
            updateBranchOptions();
        })();
    </script>
    @endpush
@endif