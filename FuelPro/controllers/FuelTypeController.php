<?php

declare(strict_types=1);

/** Fuel catalog - administrators only. */
class FuelTypeController extends CrudController
{
    protected string $route = 'fuel-types';
    protected string $listView = 'fuel_type_view';
    protected string $formView = 'fuel_type_form_view';
    protected string $menu = 'fuel-types';
    protected string $listTitle = 'Fuel Types';
    protected string $createTitle = 'Add Fuel Type';
    protected string $editTitle = 'Edit Fuel Type';

    protected function newModel(): CrudModel
    {
        return new FuelType();
    }

    protected function formFields(): array
    {
        return ['name', 'grade', 'unit_price', 'capacity_liters', 'reorder_level'];
    }

    protected function listData(): array
    {
        return ['filterOptions' => FuelType::FILTERS];
    }

    protected function authorizeRead(): void
    {
        $this->requireAdmin();
    }

    protected function authorizeWrite(): void
    {
        $this->requireAdmin();
    }
}
