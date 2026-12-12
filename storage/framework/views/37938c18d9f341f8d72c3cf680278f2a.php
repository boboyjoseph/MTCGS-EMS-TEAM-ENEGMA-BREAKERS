<?php
    $branchScope = old('branch_scope', $defaultBranchScope ?? 'all');
    $selectedBranchIds = collect(old('branch_ids', $defaultBranchIds ?? []))
        ->map(fn ($branchId) => (int) $branchId)
        ->all();
    $currentBranch = $branches->firstWhere('id', Auth::user()->getEffectiveBranchId());
?>

<div class="mb-3">
    <?php if(Auth::user()->isSuperAdmin()): ?>
        <label for="branch_scope" class="form-label fw-bold">Event visibility</label>
        <select class="form-select <?php $__errorArgs = ['branch_scope'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="branch_scope" name="branch_scope" required>
            <option value="all" <?php if($branchScope === 'all'): echo 'selected'; endif; ?>>All branches</option>
            <option value="selected" <?php if($branchScope === 'selected'): echo 'selected'; endif; ?>>Selected branches only</option>
        </select>
        <?php $__errorArgs = ['branch_scope'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

        <div id="branch-options" class="border rounded p-3 mt-2" <?php if($branchScope !== 'selected'): ?> hidden <?php endif; ?>>
            <div class="small text-muted mb-2">Select every branch that should see this event.</div>
            <div class="d-grid gap-2" style="max-height: 15rem; overflow-y: auto;">
                <?php $__currentLoopData = $branches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $branch): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="form-check d-flex align-items-center gap-2 mb-0">
                        <input class="form-check-input m-0" type="checkbox" name="branch_ids[]"
                               value="<?php echo e($branch->id); ?>" <?php if(in_array((int) $branch->id, $selectedBranchIds, true)): echo 'checked'; endif; ?>>
                        <span class="form-check-label"><?php echo e($branch->branch_name); ?></span>
                    </label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php if($errors->has('branch_ids')): ?>
            <div class="text-danger small mt-1"><?php echo e($errors->first('branch_ids')); ?></div>
        <?php endif; ?>
    <?php else: ?>
        <label class="form-label fw-bold">Branch</label>
        <?php if($currentBranch): ?>
            <div class="form-control-plaintext bg-light p-2 rounded">
                <strong><?php echo e($currentBranch->branch_name); ?></strong>
                <small class="text-muted d-block">This event will be visible only to users from your branch.</small>
            </div>
        <?php else: ?>
            <div class="alert alert-warning mb-0">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Your account is not assigned to a branch. Please contact the system administrator.
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php if(Auth::user()->isSuperAdmin()): ?>
    <?php $__env->startPush('scripts'); ?>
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
    <?php $__env->stopPush(); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\MTCGS-EMS-TEAM-ENEGMA-BREAKERS\resources\views\calendar\_branch_assignment.blade.php ENDPATH**/ ?>