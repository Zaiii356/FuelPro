<?php

declare(strict_types=1);

/** Stock OUT. Like deliveries, dispensing records are a ledger (record / delete only). */
class FuelDispensingController extends CrudController
{
    protected string $route = 'dispensing';
    protected string $listView = 'fuel_dispensing_view';
    protected string $formView = 'fuel_dispensing_form_view';
    protected string $menu = 'dispensing';
    protected string $listTitle = 'Fuel Dispensing';
    protected string $createTitle = 'Record Fuel Dispensing';
    protected string $createVerb = 'recorded';

    protected function newModel(): CrudModel
    {
        return new FuelDispensing();
    }

    protected function formFields(): array
    {
        return ['fuel_type_id', 'vehicle_id', 'liters', 'dispensed_at', 'notes'];
    }

    protected function trustedInput(): array
    {
        return ['recorded_by' => $_SESSION['user']['id'] ?? ''];
    }

    protected function listData(): array
    {
        return ['filterOptions' => array_column((new FuelType())->search(), 'name', 'id')];
    }

    protected function formData(): array
    {
        return [
            'fuelTypes' => (new FuelType())->search(),
            'vehicles' => (new Vehicle())->allActive(),
        ];
    }
}
