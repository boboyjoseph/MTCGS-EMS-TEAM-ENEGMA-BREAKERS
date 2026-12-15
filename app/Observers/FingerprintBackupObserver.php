<?php

namespace App\Observers;

use App\Models\FingerprintBackup;
use Illuminate\Database\Eloquent\Model;

class FingerprintBackupObserver
{
    public function created(Model $model): void
    {
        if ($this->hasFingerprint($model)) {
            $this->backUp($model, 'registered');
        }
    }

    public function updated(Model $model): void
    {
        if ($model->wasChanged('fingerprint_template') && $this->hasFingerprint($model)) {
            $this->backUp($model, 'updated');
        }

        if ($model->wasChanged('fingerprint_template') && ! $this->hasFingerprint($model)) {
            $this->backUp($model, 'cleared', 'Fingerprint template was removed or cleared');
        }
    }

    public function deleted(Model $model): void
    {
        $template = $model->getAttribute('fingerprint_template');
        if (is_string($template) && trim($template) !== '' && strtolower(trim($template)) !== 'null') {
            $action = request()->routeIs('admin.employee-permanent-delete') ? 'permanently_deleted' : 'deleted';
            $this->backUp($model, $action, 'Profile record was deleted');
        }
    }

    private function hasFingerprint(Model $model): bool
    {
        $template = $model->getAttribute('fingerprint_template');

        return is_string($template)
            && trim($template) !== ''
            && strtolower(trim($template)) !== 'null';
    }

    private function backUp(Model $model, string $action, ?string $reason = null): void
    {
        $template = $model->getAttribute('fingerprint_template');

        if (! is_string($template) || trim($template) === '') {
            return;
        }

        $request = request();

        FingerprintBackup::create([
            'profile_type' => $model->getMorphClass(),
            'profile_id' => $model->getKey(),
            'user_id' => $model->getAttribute('user_id'),
            'branch_id' => $model->getAttribute('branch_id'),
            'employee_number' => $model->getAttribute('employee_number'),
            'first_name' => $model->getAttribute('first_name'),
            'last_name' => $model->getAttribute('last_name'),
            'fingerprint_template' => $template,
            'is_fingerprint_registered' => (bool) $model->getAttribute('is_fingerprint_registered'),
            'action' => $action,
            'reason' => $reason,
            'backed_up_by' => auth()->id(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);
    }
}
