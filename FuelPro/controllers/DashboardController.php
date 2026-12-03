<?php

declare(strict_types=1);

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $dashboard = new Dashboard();

        $this->view('dashboard_view', [
            'title' => 'Dashboard',
            'active' => 'dashboard',
            'metrics' => $dashboard->metrics(),
            'fuelLevels' => $dashboard->fuelLevels(),
            'weekSales' => $dashboard->weeklySales(),
            'recentDispensings' => $dashboard->recentDispensings(),
            'recentDeliveries' => $dashboard->recentDeliveries(),
        ]);
    }
}
