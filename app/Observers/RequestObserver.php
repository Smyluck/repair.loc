<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RequestObserver
{
    /**
     * Handle the Request "created" event.
     */
    public function created(Request $request): void
    {
        $this->log($request, 'created');
    }

    /**
     * Handle the Request "updated" event.
     */
    public function updated(Request $request): void
    {
        $this->log($request, 'updated', $request->getOriginal());
    }

    /**
     * Handle the Request "deleted" event.
     */
    public function deleted(Request $request): void
    {
        $this->log($request, 'deleted', $request->getOriginal());
    }

    private function log(Request $request, string $action, ?array $oldValues = null): void
    {
        $newValues = null;
        if ($action !== 'deleted') {
            $newValues = $request->toArray();
        }

        try {
            AuditLog::create([
                'request_id' => $request->id,
                'user_id' => Auth::id(),
                'action' => $action,
                'old_values' => $oldValues,
                'new_values' => $newValues,
            ]);
        } catch (\Exception $e) {
            Log::error('Audit log error: '.$e->getMessage());
        }
    }
}
