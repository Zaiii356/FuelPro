<?php

declare(strict_types=1);

/**
 * Base class of every model.
 *
 * Responsibilities (MVC "Model"):
 *  - owns the database connection and runs all SQL safely (prepared statements)
 *  - turns PostgreSQL errors into friendly ValidationExceptions
 *  - offers the small validation helpers used by the setters of child classes
 */
abstract class Model
{
    protected PDO $db;
    protected ?int $id = null;

    /** @var array<string, string[]> */
    protected array $errors = [];

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // ---- getters / setters --------------------------------------------------

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function hasErrors(): bool
    {
        return $this->errors !== [];
    }

    // ---- hooks that child classes may override (polymorphism) ---------------

    /** Maps a unique index/constraint name to [input field, message]. */
    protected function uniqueConstraints(): array
    {
        return [];
    }

    /** Message shown when a foreign key (ON DELETE RESTRICT) blocks a delete. */
    protected function inUseMessage(): string
    {
        return 'This record is used by other records and cannot be deleted.';
    }

    // ---- database access ----------------------------------------------------

    protected function execute(string $sql, array $params = [], bool $isDelete = false): PDOStatement
    {
        try {
            $statement = $this->db->prepare($sql);
            $statement->execute($params);

            return $statement;
        } catch (PDOException $exception) {
            throw $this->translate($exception, $isDelete);
        }
    }

    protected function fetchAll(string $sql, array $params = []): array
    {
        return $this->execute($sql, $params)->fetchAll();
    }

    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $row = $this->execute($sql, $params)->fetch();

        return $row === false ? null : $row;
    }

    protected function fetchValue(string $sql, array $params = []): mixed
    {
        return $this->execute($sql, $params)->fetchColumn();
    }

    /** Builds a safe ILIKE pattern (escapes % and _ typed by the user). */
    protected function like(string $keyword): string
    {
        return '%' . addcslashes($keyword, '\\%_') . '%';
    }

    /**
     * Database-level error handling: converts PostgreSQL SQLSTATE codes
     * into messages that are safe and understandable for the user.
     * $isDelete tells us that a foreign-key error means "record is in use".
     */
    private function translate(PDOException $exception, bool $isDelete = false): Throwable
    {
        $state = (string) ($exception->errorInfo[0] ?? $exception->getCode());
        $detail = (string) ($exception->errorInfo[2] ?? $exception->getMessage());

        switch ($state) {
            case '23505': // unique_violation
                preg_match('/constraint "([^"]+)"/', $detail, $match);
                $constraint = $match[1] ?? '';
                $known = $this->uniqueConstraints();

                if (isset($known[$constraint])) {
                    return ValidationException::single($known[$constraint][0], $known[$constraint][1]);
                }

                return ValidationException::single('form', 'This record already exists.');

            case '23001': // restrict_violation
            case '23503': // foreign_key_violation
                $blocksDelete = $isDelete
                    || $state === '23001'
                    || str_contains($detail, 'still referenced')
                    || str_contains($detail, 'update or delete on table');

                if ($blocksDelete) {
                    return ValidationException::single('form', $this->inUseMessage());
                }

                return ValidationException::single('form', 'A selected related record does not exist.');

            case '23502': // not_null_violation
                return ValidationException::single('form', 'A required value is missing.');

            case '23514': // check_violation
                return ValidationException::single('form', 'One of the values is outside the allowed range.');

            case '22P02': // invalid_text_representation
            case '22003': // numeric_value_out_of_range
                return ValidationException::single('form', 'One of the values has an invalid format or is too large.');

            case '42501': // insufficient_privilege
                error_log('[FuelPro] Permission denied: ' . $detail);

                return ValidationException::single('form', 'The database user in config.php has no permission for this action. Grant it access to the FuelPro tables.');

            case 'P0001': // RAISE EXCEPTION inside a trigger / function
                $firstLine = trim((string) strtok($detail, "\n"));
                $message = trim((string) preg_replace('/^[A-Z]+:\s+/', '', $firstLine));

                return ValidationException::single('form', $message !== '' ? $message : 'The database rejected this action.');
        }

        error_log('[FuelPro] SQL error ' . $state . ': ' . $detail);

        // Any other 23xxx integrity error is still a data problem, not a crash.
        if (str_starts_with($state, '23')) {
            return ValidationException::single('form', 'The database rejected this data because it breaks a rule (code ' . $state . ').');
        }

        $message = 'A database error occurred (code ' . $state . ').';

        if (APP_DEBUG) {
            $message .= ' ' . trim(str_replace("\n", ' ', $detail));
        }

        return new RuntimeException($message, 0, $exception);
    }

    // ---- validation helpers used by setters --------------------------------

    /** Character count that is safe for UTF-8 names (no mbstring extension needed). */
    protected function length(string $text): int
    {
        return (int) preg_match_all('/./su', $text);
    }

    protected function addError(string $field, string $message): void
    {
        $this->errors[$field][] = $message;
    }

    protected function cleanText(string $field, string $label, mixed $value, int $min, int $max): string
    {
        $text = trim((string) $value);
        $length = $this->length($text);

        if ($text === '') {
            $this->addError($field, $label . ' is required.');
        } elseif ($length < $min) {
            $this->addError($field, $label . ' must be at least ' . $min . ' characters.');
        } elseif ($length > $max) {
            $this->addError($field, $label . ' must not exceed ' . $max . ' characters.');
        }

        return $text;
    }

    protected function cleanOptionalText(string $field, string $label, mixed $value, int $max): ?string
    {
        $text = trim((string) $value);

        if ($text === '') {
            return null;
        }

        if ($this->length($text) > $max) {
            $this->addError($field, $label . ' must not exceed ' . $max . ' characters.');
        }

        return $text;
    }

    protected function cleanNumber(string $field, string $label, mixed $value, float $min, float $max): float
    {
        $raw = trim((string) $value);

        if ($raw === '') {
            $this->addError($field, $label . ' is required.');
        } elseif (!is_numeric($raw)) {
            $this->addError($field, $label . ' must be a number.');
        } else {
            $number = (float) $raw;

            if ($number < $min) {
                $this->addError($field, $label . ' must be at least ' . $min . '.');
            } elseif ($number > $max) {
                $this->addError($field, $label . ' must not exceed ' . $max . '.');
            }

            return $number;
        }

        return 0.0;
    }

    protected function cleanForeignId(string $field, string $label, mixed $value): int
    {
        $id = filter_var(trim((string) $value), FILTER_VALIDATE_INT);

        if ($id === false || $id < 1) {
            $this->addError($field, 'Select a valid ' . $label . '.');

            return 0;
        }

        return $id;
    }

    protected function cleanChoice(string $field, string $label, mixed $value, array $allowed): string
    {
        $choice = trim((string) $value);

        if (!in_array($choice, $allowed, true)) {
            $this->addError($field, 'Choose a valid ' . $label . '.');
        }

        return $choice;
    }

    protected function cleanDateTime(string $field, string $label, mixed $value, bool $allowFuture = false): string
    {
        $raw = trim((string) $value);
        $timestamp = $raw === '' ? false : strtotime($raw);

        if ($raw === '') {
            $this->addError($field, $label . ' is required.');
        } elseif ($timestamp === false) {
            $this->addError($field, $label . ' must be a valid date and time.');
        } elseif (!$allowFuture && $timestamp > time() + 60) {
            $this->addError($field, $label . ' cannot be in the future.');
        }

        return $timestamp === false ? '' : date('Y-m-d H:i:s', $timestamp);
    }
}