<?php

declare(strict_types=1);

/**
 * Shared Create / Read / Update / Delete flow for every module.
 *
 * A child controller (VehicleController, SupplierController ...) only states
 * WHICH model and views it uses; the steps - read input, call the model,
 * catch validation errors, flash a message, redirect - are written once here.
 */
abstract class CrudController extends Controller
{
    /** Route prefix, e.g. "vehicles" -> vehicles, vehicles/create ... */
    protected string $route;
    protected string $listView;
    protected string $formView;
    protected string $menu;
    protected string $listTitle;
    protected string $createTitle;
    protected string $editTitle = '';
    protected string $createVerb = 'added';

    abstract protected function newModel(): CrudModel;

    /** POST fields the form submits. */
    abstract protected function formFields(): array;

    /** Extra data the list view needs (filter options ...). */
    protected function listData(): array
    {
        return [];
    }

    /** Extra data the form view needs (dropdown lists ...). */
    protected function formData(): array
    {
        return [];
    }

    /** Adds trusted values that must not come from the browser (e.g. the logged-in user). */
    protected function trustedInput(): array
    {
        return [];
    }

    protected function authorizeRead(): void
    {
        $this->requireAuth();
    }

    protected function authorizeWrite(): void
    {
        $this->requireAuth();
    }

    protected function authorizeDelete(): void
    {
        $this->requireAdmin();
    }

    protected function allowsEdit(): bool
    {
        return $this->editTitle !== '';
    }

    public function index(): void
    {
        $this->authorizeRead();
        $search = trim((string) ($_GET['search'] ?? ''));
        $filter = trim((string) ($_GET['filter'] ?? ''));

        $this->view($this->listView, [
            'title' => $this->listTitle,
            'active' => $this->menu,
            'records' => $this->newModel()->search($search, $filter),
            'search' => $search,
            'filter' => $filter,
        ] + $this->listData());
    }

    public function create(): void
    {
        $this->authorizeWrite();
        $this->handleForm($this->newModel(), false);
    }

    public function edit(): void
    {
        if (!$this->allowsEdit()) {
            $this->notFound();
        }

        $this->authorizeWrite();
        $record = $this->newModel()->findById($this->getId());

        if ($record === null) {
            $this->notFound();
        }

        $this->handleForm($record, true);
    }

    public function delete(): void
    {
        $this->authorizeDelete();
        $this->requirePost();
        $this->validateCsrf();

        $model = $this->newModel();

        try {
            $model->deleteById($this->getId());
            $this->flash('success', $model->label() . ' deleted successfully.');
        } catch (ValidationException $exception) {
            $this->flash('error', $exception->firstMessage());
        }

        $this->redirect($this->route);
    }

    private function handleForm(CrudModel $model, bool $isEdit): void
    {
        $old = $model->formValues();
        $errors = [];

        if ($this->isPost()) {
            $this->validateCsrf();
            $old = $this->input($this->formFields());

            try {
                $model->fill($old + $this->trustedInput())->save();
                $this->flash('success', $model->label() . ' ' . ($isEdit ? 'updated' : $this->createVerb) . ' successfully.');
                $this->redirect($this->route);
            } catch (ValidationException $exception) {
                $errors = $exception->getErrors();
            }
        }

        $this->view($this->formView, [
            'title' => $isEdit ? $this->editTitle : $this->createTitle,
            'active' => $this->menu,
            'errors' => $errors,
            'old' => $old,
            'isEdit' => $isEdit,
            'recordId' => $model->getId(),
        ] + $this->formData());
    }
}
