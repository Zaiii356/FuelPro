<?php

declare(strict_types=1);

/** Stock OUT: fuel sold / issued to a vehicle. The unit price is stamped by the database trigger. */
class FuelDispensing extends StockTransaction
{
    private int $vehicleId = 0;

    protected function table(): string
    {
        return 'fuel_dispensings';
    }

    public function label(): string
    {
        return 'Fuel dispensing';
    }

    protected function dateField(): string
    {
        return 'dispensed_at';
    }

    protected function dateLabel(): string
    {
        return 'Dispensing date and time';
    }

    public function getVehicleId(): int
    {
        return $this->vehicleId;
    }

    public function setVehicleId(mixed $value): static
    {
        $this->vehicleId = $this->cleanForeignId('vehicle_id', 'vehicle', $value);

        return $this;
    }

    public function fill(array $input): static
    {
        $this->fillCommon($input);

        return $this->setVehicleId($input['vehicle_id'] ?? '');
    }

    protected function toRow(): array
    {
        // unit_price is not sent: the trigger copies the current fuel price into the row
        return $this->commonRow() + ['vehicle_id' => $this->vehicleId];
    }

    public function formValues(): array
    {
        return $this->commonFormValues() + [
            'vehicle_id' => $this->vehicleId > 0 ? (string) $this->vehicleId : '',
        ];
    }

    /** $filter is a fuel type id. */
    public function search(string $keyword = '', string $filter = ''): array
    {
        $conditions = [];
        $params = [];

        if ($keyword !== '') {
            $conditions[] = "(v.plate_number ILIKE ? OR v.owner_name ILIKE ? OR f.name ILIKE ? OR ('FP-' || LPAD(d.id::text, 6, '0')) ILIKE ?)";
            $pattern = $this->like($keyword);
            array_push($params, $pattern, $pattern, $pattern, $pattern);
        }

        if (ctype_digit($filter) && (int) $filter > 0) {
            $conditions[] = 'd.fuel_type_id = ?';
            $params[] = (int) $filter;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        return $this->fetchAll(
            "SELECT d.*, f.name AS fuel_name, v.plate_number, v.owner_name, u.name AS recorded_by_name,
                    'FP-' || LPAD(d.id::text, 6, '0') AS reference_no,
                    (d.liters * d.unit_price) AS amount
             FROM fuel_dispensings d
             JOIN fuel_types f ON f.id = d.fuel_type_id
             JOIN vehicles   v ON v.id = d.vehicle_id
             JOIN users      u ON u.id = d.recorded_by" . $where . '
             ORDER BY d.dispensed_at DESC, d.id DESC',
            $params
        );
    }
}
