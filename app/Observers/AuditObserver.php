<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class AuditObserver
{
    private function record(
        Model $model,
        string $action,
        $oldValue = null,
        $newValue = null
    ): void {

        // These tables are already audited by SQL triggers.

        $triggerTables = [
            'Medicines',
            'Batches',
            'Sales'
        ];

        if (in_array($model->getTable(), $triggerTables, true)) {
            return;
        }

        // Protect sensitive information.

        $sensitive = [
            'PasswordHash',
            'Password',
            'password',
            'remember_token',
            'Email',
            'Phone',
            'Address',
            'Notes',
            'Dosage',
            'Instructions'
        ];

        $oldValue = $oldValue === null
            ? null
            : Arr::except($oldValue, $sensitive);

        $newValue = $newValue === null
            ? null
            : Arr::except($newValue, $sensitive);

        AuditLog::create([
            'UserID' => auth()->user()?->UserID,
            'TableName' => $model->getTable(),
            'RecordID' => $model->getKey(),
            'ActionType' => $action,

            'OldValue' => $oldValue === null
                ? null
                : json_encode($oldValue, JSON_THROW_ON_ERROR),

            'NewValue' => $newValue === null
                ? null
                : json_encode($newValue, JSON_THROW_ON_ERROR),

            'ActionDate' => now('Asia/Phnom_Penh')
        ]);
    }

    // Record newly created data.

    public function created(Model $model): void
    {
        $this->record(
            $model,
            'INSERT',
            null,
            $model->getAttributes()
        );
    }

    // Record updated data.

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        if (empty($changes)) {
            return;
        }

        $this->record(
            $model,
            'UPDATE',
            Arr::only(
                $model->getRawOriginal(),
                array_keys($changes)
            ),
            $changes
        );
    }

    // Record deleted data.

    public function deleted(Model $model): void
    {
        $this->record(
            $model,
            'DELETE',
            $model->getRawOriginal(),
            null
        );
    }
}