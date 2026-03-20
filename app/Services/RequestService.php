<?php

namespace App\Services;

use App\Models\Request as ReqModel;
use App\Models\User;
use App\RequestStatus;
use App\UserRole;
use Illuminate\Database\Eloquent\Collection;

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
        if ($user->role !== UserRole::Master) {
            // Диспетчер может обновлять без ограничений
            return $request->update($data);
        }

        // Мастер: проверка race condition
        $updatedRows = ReqModel::where('id', $request->id)
            ->where(function ($q) use ($user) {
                $q->where('assignedTo', null)
                  ->orWhere('assignedTo', $user->id);
            })
            ->update($data);

        return $updatedRows > 0;
    }

    /**
     * Взять заявку в работу (race-safe)
     */
    public function take(ReqModel $request, User $user): bool
    {
        if ($request->status !== RequestStatus::Assigned->value) {
            return false;
        }

        $updatedRows = ReqModel::where('id', $request->id)
            ->where('status', RequestStatus::Assigned->value)
            ->where(function ($q) use ($user) {
                $q->where('assignedTo', null)
                    ->orWhere('assignedTo', $user->id);
            })
            ->update([
                'status' => RequestStatus::InProgress->value,
                'assignedTo' => $user->id,
            ]);

        return $updatedRows > 0;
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