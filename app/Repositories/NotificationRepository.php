<?php

namespace App\Repositories;

use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class NotificationRepository implements NotificationRepositoryInterface
{
    public function create(array $data): Notification
    {
        return Notification::create($data);
    }

    public function findById(int $id): ?Notification
    {
        return Notification::query()->find($id);
    }

    public function findByCondition(array $condition): ?Notification
    {
        return Notification::query()->where($condition)->first();
    }

    public function findWithRecipients(int $id): Notification
    {
        return Notification::query()
            ->with(['userNotifications.user', 'userNotifications.provider.channel'])
            ->withCount('userNotifications')
            ->findOrFail($id);
    }

    public function paginate(array $filters): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 15);

        return $this->filteredQuery($filters)
            ->withCount('userNotifications')
            ->latest('id')
            ->paginate($perPage);
    }

    public function update(array $data, array $criteria): int
    {
        return Notification::query()->where($criteria)->update($data);
    }

    private function filteredQuery(array $filters): Builder
    {
        return Notification::query()
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['priority'] ?? null, fn (Builder $query, string $priority) => $query->where('priority', $priority))
            ->when($filters['idempotency_key'] ?? null, fn (Builder $query, string $key) => $query->where('idempotency_key', $key))
            ->when($filters['from'] ?? null, fn (Builder $query, string $from) => $query->where('created_at', '>=', Carbon::parse($from)->startOfDay()))
            ->when($filters['to'] ?? null, fn (Builder $query, string $to) => $query->where('created_at', '<=', Carbon::parse($to)->endOfDay()))
            ->when(
                ($filters['user_id'] ?? null) || ($filters['recipient_status'] ?? null),
                fn (Builder $query) => $query->whereHas(
                    'userNotifications',
                    fn (Builder $recipients) => $recipients
                        ->when($filters['user_id'] ?? null, fn (Builder $recipients, int $userId) => $recipients->where('user_id', $userId))
                        ->when($filters['recipient_status'] ?? null, fn (Builder $recipients, string $status) => $recipients->where('status', $status)),
                ),
            );
    }
}
