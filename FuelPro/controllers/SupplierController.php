<?php

declare(strict_types=1);

class SupplierController extends CrudController
{
    protected string $route = 'suppliers';
    protected string $listView = 'supplier_view';
    protected string $formView = 'supplier_form_view';
    protected string $menu = 'suppliers';
    protected string $listTitle = 'Suppliers';
    protected string $createTitle = 'Add Supplier';
    protected string $editTitle = 'Edit Supplier';

    protected function newModel(): CrudModel
    {
        return new Supplier();
    }

    protected function formFields(): array
    {
        return ['name', 'contact_number', 'address'];
    }
}
