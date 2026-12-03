<?php

declare(strict_types=1);

/**
 * Thrown by models when data is invalid or the database rejects it.
 * Carries field-level messages: ['field' => ['message', ...]].
 */
class ValidationException extends RuntimeException
{
    /** @var array<string, string[]> */
    private array $errors;

    public function __construct(array $errors)
    {
        parent::__construct('Validation failed.');
        $this->errors = $errors;
    }

    public static function single(string $field, string $message): self
    {
        return new self([$field => [$message]]);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function firstMessage(): string
    {
        foreach ($this->errors as $messages) {
            foreach ($messages as $message) {
                return $message;
            }
        }

        return 'The data could not be saved.';
    }
}
