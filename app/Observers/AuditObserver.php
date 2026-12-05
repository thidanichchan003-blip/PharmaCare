<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class AuditObserver
{
    private function record(
        Model $model,
        string $action,
        $oldValue = null,
        $newValue = null
    ): void {
        $sensitive = [
            'PasswordHash',
            'password',
            'remember_token',
            'Email',
            'Phone',
            'Address',
            'Notes',
            'Dosage',
            'Instructions'
        ];

        AuditLog::create([
            'UserID' => auth()->id(),
            'TableName' => $model->getTable(),
            'RecordID' => $model->getKey(),
            'ActionType' => $action,
            'OldValue' => $oldValue === null
                ? null
                : json_encode(Arr::except($oldValue, $sensitive)),
            'NewValue' => $newValue === null
                ? null
                : json_encode(Arr::except($newValue, $sensitive)),
            'ActionDate' => now()
        ]);
    }

    public function created(Model $model): void
    {
        $this->record(
            $model,
            'INSERT',
            null,
            $model->getAttributes()
        );
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();

        $this->record(
            $model,
            'UPDATE',
            Arr::only(
                $model->getOriginal(),
                array_keys($changes)
            ),
            $changes
        );
    }

    public function deleted(Model $model): void
    {
        $this->record(
            $model,
            'DELETE',
            $model->getOriginal(),
            null
        );
    }
}