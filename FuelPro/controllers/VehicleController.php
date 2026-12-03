<?php

declare(strict_types=1);

class VehicleController extends CrudController
{
    protected string $route = 'vehicles';
    protected string $listView = 'vehicle_view';
    protected string $formView = 'vehicle_form_view';
    protected string $menu = 'vehicles';
    protected string $listTitle = 'Vehicles';
    protected string $createTitle = 'Add Vehicle';
    protected string $editTitle = 'Edit Vehicle';

    protected function newModel(): CrudModel
    {
        return new Vehicle();
    }

    protected function formFields(): array
    {
        return ['plate_number', 'owner_name', 'vehicle_model', 'vehicle_type_id', 'status'];
    }

    protected function listData(): array
    {
        return ['filterOptions' => array_combine(Vehicle::STATUSES, Vehicle::STATUSES)];
    }

    protected function formData(): array
    {
        return [
            'types' => (new VehicleType())->all(),
            'statuses' => Vehicle::STATUSES,
        ];
    }
}
