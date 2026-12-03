<?php

declare(strict_types=1);

/** Stock IN: fuel received from a supplier. */
class FuelDelivery extends StockTransaction
{
    private int $supplierId = 0;
    private ?float $costPerLiter = null;

    protected function table(): string
    {
        return 'fuel_deliveries';
    }

    public function label(): string
    {
        return 'Fuel delivery';
    }

    protected function dateField(): string
    {
        return 'delivered_at';
    }

    protected function dateLabel(): string
    {
        return 'Delivery date and time';
    }

    public function getSupplierId(): int
    {
        return $this->supplierId;
    }

    public function getCostPerLiter(): ?float
    {
        return $this->costPerLiter;
    }

    public function setSupplierId(mixed $value): static
    {
        $this->supplierId = $this->cleanForeignId('supplier_id', 'supplier', $value);

        return $this;
    }

    public function setCostPerLiter(mixed $value): static
    {
        $this->costPerLiter = $this->cleanNumber('cost_per_liter', 'Cost per liter', $value, 0, 100000);

        return $this;
    }

    public function fill(array $input): static
    {
        $this->fillCommon($input);

        return $this->setSupplierId($input['supplier_id'] ?? '')
            ->setCostPerLiter($input['cost_per_liter'] ?? '');
    }

    protected function toRow(): array
    {
        return $this->commonRow() + [
            'supplier_id' => $this->supplierId,
            'cost_per_liter' => $this->costPerLiter,
        ];
    }

    public function formValues(): array
    {
        return $this->commonFormValues() + [
            'supplier_id' => $this->supplierId > 0 ? (string) $this->supplierId : '',
            'cost_per_liter' => $this->costPerLiter === null ? '' : number_format($this->costPerLiter, 2, '.', ''),
        ];
    }

    /** $filter is a fuel type id. */
    public function search(string $keyword = '', string $filter = ''): array
    {
        $conditions = [];
        $params = [];

        if ($keyword !== '') {
            $conditions[] = '(s.name ILIKE ? OR f.name ILIKE ? OR d.notes ILIKE ?)';
            $pattern = $this->like($keyword);
            array_push($params, $pattern, $pattern, $pattern);
        }

        if (ctype_digit($filter) && (int) $filter > 0) {
            $conditions[] = 'd.fuel_type_id = ?';
            $params[] = (int) $filter;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        return $this->fetchAll(
            'SELECT d.*, f.name AS fuel_name, s.name AS supplier_name, u.name AS recorded_by_name,
                    (d.liters * d.cost_per_liter) AS total_cost
             FROM fuel_deliveries d
             JOIN fuel_types f ON f.id = d.fuel_type_id
             JOIN suppliers  s ON s.id = d.supplier_id
             JOIN users      u ON u.id = d.recorded_by' . $where . '
             ORDER BY d.delivered_at DESC, d.id DESC',
            $params
        );
    }
}
