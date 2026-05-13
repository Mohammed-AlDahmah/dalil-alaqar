<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    protected DashboardService $dashboardService;

    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    /**
     * عرض صفحة Dashboard الرئيسية
     */
    public function index(): Response
    {
        return Inertia::render('Dashboard', [
            'stats' => $this->dashboardService->getDashboardStats(),
            'recentActivities' => $this->dashboardService->getRecentActivities(10),
            'chartData' => $this->dashboardService->getChartData(),
            'alerts' => $this->dashboardService->getAlerts(),
        ]);
    }
}
