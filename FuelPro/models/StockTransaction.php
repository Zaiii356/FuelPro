<?php

declare(strict_types=1);

/**
 * Parent of FuelDelivery (stock IN) and FuelDispensing (stock OUT).
 * Everything the two share - fuel type, liters, date, notes and the user who
 * recorded it - is written once here (inheritance); each child adds its own fields.
 */
abstract class StockTransaction extends CrudModel
{
    protected int $fuelTypeId = 0;
    protected ?float $liters = null;
    protected string $transactedAt;
    protected ?int $recordedBy = null;
    protected ?string $notes = null;

    public function __construct()
    {
        parent::__construct();
        $this->transactedAt = date('Y-m-d H:i:s');
    }

    /** Name of the date column / form field: delivered_at or dispensed_at. */
    abstract protected function dateField(): string;

    abstract protected function dateLabel(): string;

    // ---- getters ----------------------------------------------------------

    public function getFuelTypeId(): int
    {
        return $this->fuelTypeId;
    }

    public function getLiters(): ?float
    {
        return $this->liters;
    }

    public function getTransactedAt(): string
    {
        return $this->transactedAt;
    }

    public function getRecordedBy(): ?int
    {
        return $this->recordedBy;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    // ---- setters ----------------------------------------------------------

    public function setFuelTypeId(mixed $value): static
    {
        $this->fuelTypeId = $this->cleanForeignId('fuel_type_id', 'fuel type', $value);

        return $this;
    }

    public function setLiters(mixed $value): static
    {
        $this->liters = $this->cleanNumber('liters', 'Quantity', $value, 0.01, 1000000);

        return $this;
    }

    public function setTransactedAt(mixed $value): static
    {
        $this->transactedAt = $this->cleanDateTime($this->dateField(), $this->dateLabel(), $value);

        return $this;
    }

    public function setRecordedBy(mixed $value): static
    {
        $this->recordedBy = $this->cleanForeignId('recorded_by', 'user', $value);

        return $this;
    }

    public function setNotes(mixed $value): static
    {
        $this->notes = $this->cleanOptionalText('notes', 'Notes', $value, 500);

        return $this;
    }

    // ---- shared helpers for the child classes -------------------------------

    protected function fillCommon(array $input): void
    {
        $this->resetErrors();
        $this->setFuelTypeId($input['fuel_type_id'] ?? '')
            ->setLiters($input['liters'] ?? '')
            ->setTransactedAt($input[$this->dateField()] ?? '')
            ->setRecordedBy($input['recorded_by'] ?? '')
            ->setNotes($input['notes'] ?? '');
    }

    protected function commonRow(): array
    {
        return [
            'fuel_type_id' => $this->fuelTypeId,
            'liters' => $this->liters,
            $this->dateField() => $this->transactedAt,
            'recorded_by' => $this->recordedBy,
            'notes' => $this->notes,
        ];
    }

    protected function commonFormValues(): array
    {
        return [
            'fuel_type_id' => $this->fuelTypeId > 0 ? (string) $this->fuelTypeId : '',
            'liters' => $this->liters === null ? '' : number_format($this->liters, 2, '.', ''),
            $this->dateField() => date('Y-m-d\TH:i', strtotime($this->transactedAt)),
            'notes' => (string) $this->notes,
        ];
    }
}
