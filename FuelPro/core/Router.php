<?php

declare(strict_types=1);

/** Maps ?route=... to a controller method. Unknown routes show the 404 page. */
final class Router
{
    private const ROUTES = [
        'login' => [AuthController::class, 'login'],
        'logout' => [AuthController::class, 'logout'],
        'dashboard' => [DashboardController::class, 'index'],

        'fuel-types' => [FuelTypeController::class, 'index'],
        'fuel-types/create' => [FuelTypeController::class, 'create'],
        'fuel-types/edit' => [FuelTypeController::class, 'edit'],
        'fuel-types/delete' => [FuelTypeController::class, 'delete'],

        'staff' => [StaffController::class, 'index'],
        'staff/create' => [StaffController::class, 'create'],
        'staff/edit' => [StaffController::class, 'edit'],
        'staff/password' => [StaffController::class, 'password'],
        'staff/delete' => [StaffController::class, 'delete'],

        'suppliers' => [SupplierController::class, 'index'],
        'suppliers/create' => [SupplierController::class, 'create'],
        'suppliers/edit' => [SupplierController::class, 'edit'],
        'suppliers/delete' => [SupplierController::class, 'delete'],

        'vehicles' => [VehicleController::class, 'index'],
        'vehicles/create' => [VehicleController::class, 'create'],
        'vehicles/edit' => [VehicleController::class, 'edit'],
        'vehicles/delete' => [VehicleController::class, 'delete'],

        'deliveries' => [FuelDeliveryController::class, 'index'],
        'deliveries/create' => [FuelDeliveryController::class, 'create'],
        'deliveries/delete' => [FuelDeliveryController::class, 'delete'],

        'dispensing' => [FuelDispensingController::class, 'index'],
        'dispensing/create' => [FuelDispensingController::class, 'create'],
        'dispensing/delete' => [FuelDispensingController::class, 'delete'],
    ];

    public function dispatch(): void
    {
        $base = new Controller();
        $route = trim((string) ($_GET['route'] ?? ''), '/');

        if ($route === '') {
            $base->redirect(isset($_SESSION['user']) ? 'dashboard' : 'login');
        }

        if (!isset(self::ROUTES[$route])) {
            $base->notFound();
        }

        [$controllerClass, $method] = self::ROUTES[$route];
        (new $controllerClass())->$method();
    }
}