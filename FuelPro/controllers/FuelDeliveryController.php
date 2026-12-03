<?php

declare(strict_types=1);

/** Stock IN. Deliveries are a ledger: they can be recorded or deleted (admin) but not edited. */
class FuelDeliveryController extends CrudController
{
    protected string $route = 'deliveries';
    protected string $listView = 'fuel_delivery_view';
    protected string $formView = 'fuel_delivery_form_view';
    protected string $menu = 'deliveries';
    protected string $listTitle = 'Fuel Deliveries';
    protected string $createTitle = 'Record Fuel Delivery';
    protected string $createVerb = 'recorded';

    protected function newModel(): CrudModel
    {
        return new FuelDelivery();
    }

    protected function formFields(): array
    {
        return ['fuel_type_id', 'supplier_id', 'liters', 'cost_per_liter', 'delivered_at', 'notes'];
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
            'suppliers' => (new Supplier())->allForSelect(),
        ];
    }
}
