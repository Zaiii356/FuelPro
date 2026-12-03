<?php

declare(strict_types=1);

/** Staff account management - administrators only. */
class StaffController extends CrudController
{
    protected string $route = 'staff';
    protected string $listView = 'staff_view';
    protected string $formView = 'staff_form_view';
    protected string $menu = 'staff';
    protected string $listTitle = 'Staff Accounts';
    protected string $createTitle = 'Add Staff Account';
    protected string $createVerb = 'created';
    protected string $editTitle = 'Edit Staff Account';

    protected function newModel(): CrudModel
    {
        return new Staff();
    }

    protected function formFields(): array
    {
        return ['name', 'email', 'is_active', 'password', 'password_confirmation'];
    }

    /** The logged-in admin's id comes from the session, never from the form. */
    protected function trustedInput(): array
    {
        return ['actor_id' => (int) ($_SESSION['user']['id'] ?? 0)];
    }

    protected function listData(): array
    {
        return ['filterOptions' => Staff::FILTERS];
    }

    protected function authorizeRead(): void
    {
        $this->requireAdmin();
    }

    protected function authorizeWrite(): void
    {
        $this->requireAdmin();
    }

    protected function authorizeDelete(): void
    {
        $this->requireAdmin();
    }

    /** An admin may edit any staff account and their own, but not another admin's. */
    public function edit(): void
    {
        $admin = $this->requireAdmin();
        $account = (new Staff())->findAccount($this->getId());

        if ($account === null) {
            $this->notFound();
        }

        if ($account['role'] !== 'staff' && $account['id'] !== (int) $admin['id']) {
            $this->flash('error', 'You cannot edit another administrator\'s account.');
            $this->redirect($this->route);
        }

        parent::edit();
    }

    public function delete(): void
    {
        $admin = $this->requireAdmin();
        $this->requirePost();
        $this->validateCsrf();

        $model = new Staff();

        try {
            $model->deleteStaff($this->getId(), (int) $admin['id']);
            $this->flash('success', 'Staff account deleted successfully.');
        } catch (ValidationException $exception) {
            $this->flash('error', $exception->firstMessage());
        }

        $this->redirect($this->route);
    }

    public function password(): void
    {
        $admin = $this->requireAdmin();
        $model = new Staff();
        $id = $this->getId();
        $account = $model->findAccount($id);

        if ($account === null) {
            $this->notFound();
        }

        $errors = [];

        if ($this->isPost()) {
            $this->validateCsrf();
            $input = $this->input(['password', 'password_confirmation']);

            try {
                $model->changePassword($id, $input['password'], $input['password_confirmation'], (int) $admin['id']);
                $this->flash('success', 'Password for ' . $account['name'] . ' was changed successfully.');
                $this->redirect($this->route);
            } catch (ValidationException $exception) {
                $errors = $exception->getErrors();
            }
        }

        $this->view('staff_password_view', [
            'title' => 'Change Password',
            'active' => $this->menu,
            'errors' => $errors,
            'account' => $account,
        ]);
    }
}