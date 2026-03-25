<?php

namespace App\Services;

use App\Models\Request as ReqModel;
use App\Models\User;
use App\RequestStatus;
use App\UserRole;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class RequestService
{
    /**
     * Создать новую заявку
     */
    public function create(array $data): ReqModel
    {
        return ReqModel::create($data);
    }

    /**
     * Обновить заявку с проверкой прав и race condition
     */
    public function update(ReqModel $request, array $data, User $user): bool
    {
        if ($user->role !== UserRole::Master || $request->status != RequestStatus::Assigned->value) {
            return $request->update($data);
        }

        return DB::transaction(function () use ($request, $data, $user) {
            // Блокируем строку для обновления
            $request = ReqModel::where('id', $request->id)
                ->where('status', RequestStatus::Assigned->value)
                ->lockForUpdate()
                ->first();

            if (!$request) {
                return false;
            }

            if ($request->assignedTo !== null && $request->assignedTo !== $user->id) {
                return false;
            }

            return $request->update($data);
        });
    }

    /**
     * Взять заявку в работу (race-safe)
     */
    public function take(ReqModel $request, User $user): bool
    {
        return DB::transaction(function () use ($request, $user) {
            $request = ReqModel::where('id', $request->id)
                ->where('status', RequestStatus::Assigned->value)
                ->lockForUpdate()
                ->first();

            if (!$request) {
                return false;
            }

            if ($request->assignedTo !== null && $request->assignedTo !== $user->id) {
                return false;
            }

            return $request->update([
                'status' => RequestStatus::InProgress->value,
                'assignedTo' => $user->id,
            ]);
        });
    }

    /**
     * Завершить заявку
     */
    public function complete(ReqModel $request, User $user): bool
    {
        if ($request->status !== RequestStatus::InProgress->value || $request->assignedTo !== $user->id) {
            return false;
        }

        return $request->update(['status' => RequestStatus::Done->value]);
    }

    /**
     * Получить заявки для диспетчера с фильтром
     */
    public function getForDispatcher(?string $status = null)
    {
        return ReqModel::with('assignedMaster', 'auditLogs.user')
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderBy('created_at', 'desc');
    }

    /**
     * Получить заявки для мастера
     */
    public function getForMaster(User $user)
    {
        return ReqModel::where('assignedTo', $user->id)
            ->with('assignedMaster')
            ->orderBy('created_at', 'desc');
    }
}
