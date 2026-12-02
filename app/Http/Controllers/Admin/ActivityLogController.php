<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogService,
    ) {
    }

    /**
     * Display the paginated activity log history for portfolio and category changes.
     */
    public function index(Request $request): View
    {
        $activeType = $request->string('tipe')->trim()->toString();
        $logs = $this->activityLogService->getPaginatedLogs($activeType);

        return view('admin.activity-logs.index', compact('logs', 'activeType'));
    }
}
