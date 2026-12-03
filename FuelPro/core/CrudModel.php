<?php

declare(strict_types=1);

/**
 * A model that maps one database table and supports Create / Read / Update / Delete.
 *
 * Child classes (FuelType, Vehicle, Supplier, StockTransaction ...) describe
 * WHAT their table looks like (toRow, fill, search ...); this class decides HOW
 * to save, load and delete. Calling $model->save() therefore behaves differently
 * for every child class - that is the polymorphism used by CrudController.
 */
abstract class CrudModel extends Model
{
    abstract protected function table(): string;

    /** Human readable name used in messages, e.g. "Fuel type". */
    abstract public function label(): string;

    /** Column => value pairs written to the database. */
    abstract protected function toRow(): array;

    /** Loads the posted form input through the setters (each setter validates). */
    abstract public function fill(array $input): static;

    /** Input-name => string values used to (re)display the form. */
    abstract public function formValues(): array;

    /** Rows for the list page. $filter has a different meaning in each model. */
    abstract public function search(string $keyword = '', string $filter = ''): array;

    /** Cross-field rules that cannot be checked by a single setter. */
    protected function validateRules(): void
    {
    }

    /** Builds an object from a database row (needed only by editable models). */
    protected function hydrate(array $row): static
    {
        throw new LogicException($this->label() . ' records cannot be loaded for editing.');
    }

    protected function resetErrors(): void
    {
        $this->errors = [];
    }

    public function findById(int $id): ?static
    {
        $row = $this->fetchOne('SELECT * FROM ' . $this->table() . ' WHERE id = ?', [$id]);

        return $row === null ? null : $this->hydrate($row);
    }

    /** Inserts a new row, or updates the row when this object already has an id. */
    public function save(): int
    {
        $this->validateRules();

        if ($this->hasErrors()) {
            throw new ValidationException($this->errors);
        }

        $row = $this->toRow();
        $columns = array_keys($row);

        if ($this->id === null) {
            $sql = 'INSERT INTO ' . $this->table() . ' (' . implode(', ', $columns) . ')'
                . ' VALUES (' . implode(', ', array_fill(0, count($columns), '?')) . ') RETURNING id';
            $this->id = (int) $this->fetchValue($sql, array_values($row));

            return $this->id;
        }

        $assignments = implode(', ', array_map(static fn (string $column): string => $column . ' = ?', $columns));
        $this->execute(
            'UPDATE ' . $this->table() . ' SET ' . $assignments . ' WHERE id = ?',
            [...array_values($row), $this->id]
        );

        return $this->id;
    }

    public function deleteById(int $id): void
    {
        $statement = $this->execute('DELETE FROM ' . $this->table() . ' WHERE id = ?', [$id], true);

        if ($statement->rowCount() === 0) {
            throw ValidationException::single('form', $this->label() . ' record was not found.');
        }
    }
}