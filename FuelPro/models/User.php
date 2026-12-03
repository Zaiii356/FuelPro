<?php

declare(strict_types=1);

class User extends Model
{
    private string $name = '';
    private string $email = '';
    private string $role = 'staff';

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /** Data kept in $_SESSION after a successful login (never the password hash). */
    public function toSession(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];
    }

    /** Fresh session data for an account that still exists and is active, otherwise null. */
    public function findActiveSession(int $id): ?array
    {
        $row = $this->fetchOne('SELECT id, name, email, role, is_active FROM users WHERE id = ?', [$id]);

        if ($row === null || !filter_var($row['is_active'], FILTER_VALIDATE_BOOLEAN)) {
            return null;
        }

        return [
            'id' => (int) $row['id'],
            'name' => (string) $row['name'],
            'email' => (string) $row['email'],
            'role' => (string) $row['role'],
        ];
    }

    /**
     * Validates the credentials and loads this object from the database.
     *
     * @throws ValidationException when the input is invalid or the login fails
     */
    public function authenticate(string $email, string $password): static
    {
        $email = strtolower(trim($email));
        $this->errors = [];

        if ($email === '') {
            $this->addError('email', 'Email is required.');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $this->length($email) > 150) {
            $this->addError('email', 'Enter a valid email address.');
        }

        if ($password === '') {
            $this->addError('password', 'Password is required.');
        } elseif ($this->length($password) < 6 || $this->length($password) > 100) {
            $this->addError('password', 'Password must be between 6 and 100 characters.');
        }

        if ($this->hasErrors()) {
            throw new ValidationException($this->errors);
        }

        $row = $this->fetchOne(
            'SELECT id, name, email, password_hash, role, is_active FROM users WHERE email = ?',
            [$email]
        );

        if ($row === null || !password_verify($password, (string) $row['password_hash'])) {
            throw ValidationException::single('login', 'The email or password is incorrect.');
        }

        // Checked only after the password is correct, so strangers cannot learn which accounts exist.
        if (!filter_var($row['is_active'], FILTER_VALIDATE_BOOLEAN)) {
            throw ValidationException::single('login', 'Your account is inactive. Please contact the administrator.');
        }

        $this->id = (int) $row['id'];
        $this->name = (string) $row['name'];
        $this->email = (string) $row['email'];
        $this->role = (string) $row['role'];

        return $this;
    }
}