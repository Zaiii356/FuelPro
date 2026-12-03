<?php

declare(strict_types=1);

class FuelType extends CrudModel
{
    public const FILTERS = [
        'low' => 'Low stock',
        'healthy' => 'Healthy',
    ];

    private string $name = '';
    private string $grade = '';
    private ?float $unitPrice = null;
    private ?float $capacityLiters = null;
    private ?float $reorderLevel = null;

    protected function table(): string
    {
        return 'fuel_types';
    }

    public function label(): string
    {
        return 'Fuel type';
    }

    protected function uniqueConstraints(): array
    {
        return ['uq_fuel_types_name' => ['name', 'A fuel type with this name already exists.']];
    }

    protected function inUseMessage(): string
    {
        return 'This fuel type has delivery or dispensing history and cannot be deleted.';
    }

    // ---- getters ----------------------------------------------------------

    public function getName(): string
    {
        return $this->name;
    }

    public function getGrade(): string
    {
        return $this->grade;
    }

    public function getUnitPrice(): ?float
    {
        return $this->unitPrice;
    }

    public function getCapacityLiters(): ?float
    {
        return $this->capacityLiters;
    }

    public function getReorderLevel(): ?float
    {
        return $this->reorderLevel;
    }

    // ---- setters (each one validates its own value) -------------------------

    public function setName(mixed $value): static
    {
        $this->name = $this->cleanText('name', 'Fuel name', $value, 2, 80);

        return $this;
    }

    public function setGrade(mixed $value): static
    {
        $this->grade = $this->cleanText('grade', 'Fuel grade', $value, 2, 50);

        return $this;
    }

    public function setUnitPrice(mixed $value): static
    {
        $this->unitPrice = $this->cleanNumber('unit_price', 'Price per liter', $value, 0, 100000);

        return $this;
    }

    public function setCapacityLiters(mixed $value): static
    {
        $this->capacityLiters = $this->cleanNumber('capacity_liters', 'Tank capacity', $value, 0.01, 1000000);

        return $this;
    }

    public function setReorderLevel(mixed $value): static
    {
        $this->reorderLevel = $this->cleanNumber('reorder_level', 'Reorder level', $value, 0, 1000000);

        return $this;
    }

    // ---- CrudModel contract -------------------------------------------------

    public function fill(array $input): static
    {
        $this->resetErrors();

        return $this->setName($input['name'] ?? '')
            ->setGrade($input['grade'] ?? '')
            ->setUnitPrice($input['unit_price'] ?? '')
            ->setCapacityLiters($input['capacity_liters'] ?? '')
            ->setReorderLevel($input['reorder_level'] ?? '');
    }

    protected function validateRules(): void
    {
        $bothValid = !isset($this->errors['capacity_liters']) && !isset($this->errors['reorder_level']);

        if ($bothValid && $this->reorderLevel > $this->capacityLiters) {
            $this->addError('reorder_level', 'The reorder level cannot exceed the tank capacity.');
        }
    }

    protected function toRow(): array
    {
        return [
            'name' => $this->name,
            'grade' => $this->grade,
            'unit_price' => $this->unitPrice,
            'capacity_liters' => $this->capacityLiters,
            'reorder_level' => $this->reorderLevel,
        ];
    }

    public function formValues(): array
    {
        $number = static fn (?float $value): string => $value === null ? '' : number_format($value, 2, '.', '');

        return [
            'name' => $this->name,
            'grade' => $this->grade,
            'unit_price' => $number($this->unitPrice),
            'capacity_liters' => $number($this->capacityLiters),
            'reorder_level' => $number($this->reorderLevel),
        ];
    }

    protected function hydrate(array $row): static
    {
        $fuel = new static();
        $fuel->id = (int) $row['id'];
        $fuel->name = (string) $row['name'];
        $fuel->grade = (string) $row['grade'];
        $fuel->unitPrice = (float) $row['unit_price'];
        $fuel->capacityLiters = (float) $row['capacity_liters'];
        $fuel->reorderLevel = (float) $row['reorder_level'];

        return $fuel;
    }

    /** Fuel types together with their live stock (reads the v_fuel_inventory view). */
    public function search(string $keyword = '', string $filter = ''): array
    {
        $conditions = [];
        $params = [];

        if ($keyword !== '') {
            $conditions[] = '(name ILIKE ? OR grade ILIKE ?)';
            $params[] = $this->like($keyword);
            $params[] = $this->like($keyword);
        }

        if ($filter === 'low') {
            $conditions[] = 'is_low = TRUE';
        } elseif ($filter === 'healthy') {
            $conditions[] = 'is_low = FALSE';
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        $rows = $this->fetchAll('SELECT * FROM v_fuel_inventory' . $where . ' ORDER BY name ASC', $params);

        foreach ($rows as &$row) {
            $row['is_low'] = filter_var($row['is_low'], FILTER_VALIDATE_BOOLEAN);
        }
        unset($row);

        return $rows;
    }
}