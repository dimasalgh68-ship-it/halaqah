<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class AuditLogObserver
{
    protected function makeLog($event, $model)
    {
        $userId = Auth::id();
        $diff = null;

        if ($event === 'updated') {
            $changes = $model->getChanges();
            $original = array_intersect_key($model->getOriginal(), $changes);
            $diff = ['before' => $original, 'after' => $changes];
        }

        AuditLog::create([
            'user_id' => $userId,
            'action' => $event,
            'resource_type' => get_class($model),
            'resource_id' => $model->getKey(),
            'diff' => $diff,
            'ip' => Request::ip(),
        ]);
    }

    public function created($model)
    {
        $this->makeLog('created', $model);
    }

    public function updated($model)
    {
        $this->makeLog('updated', $model);
    }

    public function deleted($model)
    {
        $this->makeLog('deleted', $model);
    }

    public function restored($model)
    {
        $this->makeLog('restored', $model);
    }

    public function forceDeleted($model)
    {
        $this->makeLog('forceDeleted', $model);
    }
}