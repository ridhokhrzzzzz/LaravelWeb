<?php

namespace App\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Models\Activity;

class ActivityLogService
{
    /**
     * Retrieve paginated activity logs with eager-loaded causer and subject.
     *
     * @return LengthAwarePaginator<int, Activity>
     */
    public function getPaginatedLogs(?string $logName = null, int $perPage = 15): LengthAwarePaginator
    {
        return Activity::query()
            ->with(['causer', 'subject'])
            ->when($logName !== null && $logName !== '', function (Builder $query) use ($logName): void {
                $query->where('log_name', $logName);
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }
}
