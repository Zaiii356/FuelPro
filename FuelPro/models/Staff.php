<?php

declare(strict_types=1);

/**
 * Staff accounts (rows of the "users" table with role = 'staff').
 * Used by the admin-only "Staff Accounts" page: add, view, edit, delete, change password.
 */
class Staff extends CrudModel
{
    public const FILTERS = [
        'staff' => 'Staff',
        'admin' => 'Administrator',
    ];

    public const STATUSES = [
        '1' => 'Active',
        '0' => 'Inactive',
    ];

    private const PASSWORD_MIN = 8;
    private const PASSWORD_MAX = 72; // bcrypt only uses the first 72 bytes

    private string $name = '';
    private string $email = '';
    private string $password = '';
    private string $passwordConfirmation = '';
    private string $isActive = '1';
    private int $actorId = 0;
    private string $role = 'staff';

    protected function table(): string
    {
        return 'users';
    }

    public function label(): string
    {
        return 'Staff account';
    }

    protected function uniqueConstraints(): array
    {
        return [];
    }

    protected function inUseMessage(): string
    {
        return 'This account has recorded deliveries or dispensing transactions and cannot be deleted. Set its status to Inactive instead.';
    }

    // ---- setters (each one validates its own value) -------------------------

    public function setName(mixed $value): static
    {
        $this->name = $this->cleanText('name', 'Full name', $value, 2, 100);

        return $this;
    }

    public function setEmail(mixed $value): static
    {
        $email = strtolower(trim((string) $value));

        if ($email === '') {
            $this->addError('email', 'Email is required.');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $this->length($email) > 150) {
            $this->addError('email', 'Enter a valid email address (maximum 150 characters).');
        }

        $this->email = $email;

        return $this;
    }

    public function setStatus(mixed $value): static
    {
        $this->isActive = $this->cleanChoice('is_active', 'status', $value, ['1', '0']);

        return $this;
    }

    public function setPassword(mixed $value, mixed $confirmation): static
    {
        $this->password = (string) $value;
        $this->passwordConfirmation = (string) $confirmation;
        $this->checkPassword($this->password, $this->passwordConfirmation);

        return $this;
    }

    private function checkPassword(string $password, string $confirmation): void
    {
        $length = $this->length($password);

        if ($password === '') {
            $this->addError('password', 'Password is required.');
        } elseif ($length < self::PASSWORD_MIN) {
            $this->addError('password', 'Password must be at least ' . self::PASSWORD_MIN . ' characters.');
        } elseif (strlen($password) > self::PASSWORD_MAX) {
            $this->addError('password', 'Password must not exceed ' . self::PASSWORD_MAX . ' characters.');
        } elseif ($password !== $confirmation) {
            $this->addError('password_confirmation', 'The password confirmation does not match.');
        }
    }

    // ---- CrudModel contract -------------------------------------------------

    public function fill(array $input): static
    {
        $this->resetErrors();
        $this->actorId = (int) ($input['actor_id'] ?? 0);

        $this->setName($input['name'] ?? '')
            ->setEmail($input['email'] ?? '');

        // Administrator accounts keep their current status; only staff status can be changed.
        if ($this->role === 'staff') {
            $this->setStatus($input['is_active'] ?? '');
        }

        $password = (string) ($input['password'] ?? '');
        $confirmation = (string) ($input['password_confirmation'] ?? '');

        // Required for a new account; when editing, blank means "keep the current password".
        if ($this->id === null || $password !== '' || $confirmation !== '') {
            $this->setPassword($password, $confirmation);
        }

        return $this;
    }

    protected function hydrate(array $row): static
    {
        $account = new static();
        $account->id = (int) $row['id'];
        $account->name = (string) $row['name'];
        $account->email = (string) $row['email'];
        $account->role = (string) $row['role'];
        $account->isActive = filter_var($row['is_active'], FILTER_VALIDATE_BOOLEAN) ? '1' : '0';

        return $account;
    }

    protected function validateRules(): void
    {
        if ($this->id !== null && $this->id === $this->actorId && $this->isActive === '0') {
            $this->addError('is_active', 'You cannot deactivate your own account.');
        }

        if (isset($this->errors['email']) || $this->email === '') {
            return;
        }

        $sql = 'SELECT COUNT(*) FROM users WHERE LOWER(email) = ?';
        $params = [$this->email];

        if ($this->id !== null) { // when editing, ignore the account's own email
            $sql .= ' AND id <> ?';
            $params[] = $this->id;
        }

        $exists = (int) $this->fetchValue($sql, $params);

        if ($exists > 0) {
            $this->addError('email', 'An account with this email already exists.');
        }
    }

    protected function toRow(): array
    {
        $row = [
            'name' => $this->name,
            'email' => $this->email,
            'is_active' => $this->isActive === '1' ? 'true' : 'false',
        ];

        if ($this->password !== '') {
            $row['password_hash'] = password_hash($this->password, PASSWORD_DEFAULT);
        }

        if ($this->id === null) {
            $row['role'] = 'staff'; // accounts created here are always staff; editing never changes the role
        }

        return $row;
    }

    /** Never returns passwords, so they are never printed back into the form. */
    public function formValues(): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'is_active' => $this->isActive,
        ];
    }

    public function search(string $keyword = '', string $filter = ''): array
    {
        $conditions = [];
        $params = [];

        if ($keyword !== '') {
            $conditions[] = '(name ILIKE ? OR email ILIKE ?)';
            $params[] = $this->like($keyword);
            $params[] = $this->like($keyword);
        }

        if (isset(self::FILTERS[$filter])) {
            $conditions[] = 'role = ?';
            $params[] = $filter;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        $rows = $this->fetchAll(
            'SELECT id, name, email, role, is_active FROM users' . $where . ' ORDER BY role ASC, name ASC',
            $params
        );

        foreach ($rows as &$row) {
            $row['is_active'] = filter_var($row['is_active'], FILTER_VALIDATE_BOOLEAN);
        }
        unset($row);

        return $rows;
    }

    // ---- extra actions ------------------------------------------------------

    /** @return array{id:int,name:string,email:string,role:string}|null */
    public function findAccount(int $id): ?array
    {
        $row = $this->fetchOne('SELECT id, name, email, role FROM users WHERE id = ?', [$id]);

        return $row === null ? null : [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'email' => (string) $row['email'],
            'role' => (string) $row['role'],
        ];
    }

    /**
     * Sets a new password. An administrator may reset any staff account
     * and their own password, but not another administrator's.
     *
     * @throws ValidationException
     */
    public function changePassword(int $id, string $password, string $confirmation, int $actorId): void
    {
        $account = $this->findAccount($id);

        if ($account === null) {
            throw ValidationException::single('form', 'Account was not found.');
        }

        if ($account['role'] !== 'staff' && $account['id'] !== $actorId) {
            throw ValidationException::single('form', 'You cannot change another administrator\'s password.');
        }

        $this->resetErrors();
        $this->checkPassword($password, $confirmation);

        if ($this->hasErrors()) {
            throw new ValidationException($this->errors);
        }

        $this->execute(
            'UPDATE users SET password_hash = ? WHERE id = ?',
            [password_hash($password, PASSWORD_DEFAULT), $id]
        );
    }

    /**
     * Deletes a staff account. Blocked for yourself, for administrators,
     * and for accounts that already recorded deliveries or dispensing.
     *
     * @throws ValidationException
     */
    public function deleteStaff(int $id, int $actorId): void
    {
        $account = $this->findAccount($id);

        if ($account === null) {
            throw ValidationException::single('form', 'Account was not found.');
        }

        if ($account['id'] === $actorId) {
            throw ValidationException::single('form', 'You cannot delete your own account.');
        }

        if ($account['role'] !== 'staff') {
            throw ValidationException::single('form', 'Administrator accounts cannot be deleted.');
        }

        $history = (int) $this->fetchValue(
            'SELECT (SELECT COUNT(*) FROM fuel_deliveries WHERE recorded_by = ?)
                  + (SELECT COUNT(*) FROM fuel_dispensings WHERE recorded_by = ?)',
            [$id, $id]
        );

        if ($history > 0) {
            throw ValidationException::single('form', $this->inUseMessage());
        }

        $this->deleteById($id);
    }
}
