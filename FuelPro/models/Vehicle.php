<?php

declare(strict_types=1);

class Vehicle extends CrudModel
{
    public const STATUSES = ['Active', 'Maintenance', 'Inactive'];

    private string $plateNumber = '';
    private string $ownerName = '';
    private string $vehicleModel = '';
    private int $vehicleTypeId = 0;
    private string $status = 'Active';

    protected function table(): string
    {
        return 'vehicles';
    }

    public function label(): string
    {
        return 'Vehicle';
    }

    protected function uniqueConstraints(): array
    {
        return ['uq_vehicles_plate_number' => ['plate_number', 'This plate number is already registered.']];
    }

    protected function inUseMessage(): string
    {
        return 'This vehicle has dispensing history and cannot be deleted. Set its status to Inactive instead.';
    }

    // ---- getters ----------------------------------------------------------

    public function getPlateNumber(): string
    {
        return $this->plateNumber;
    }

    public function getOwnerName(): string
    {
        return $this->ownerName;
    }

    public function getVehicleModel(): string
    {
        return $this->vehicleModel;
    }

    public function getVehicleTypeId(): int
    {
        return $this->vehicleTypeId;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    // ---- setters ----------------------------------------------------------

    public function setPlateNumber(mixed $value): static
    {
        $plate = strtoupper($this->cleanText('plate_number', 'Plate number', $value, 3, 20));

        if ($plate !== '' && !isset($this->errors['plate_number']) && !preg_match('/^[A-Z0-9][A-Z0-9 -]{2,19}$/', $plate)) {
            $this->addError('plate_number', 'Use letters, numbers, spaces, or hyphens only.');
        }

        $this->plateNumber = $plate;

        return $this;
    }

    public function setOwnerName(mixed $value): static
    {
        $this->ownerName = $this->cleanText('owner_name', 'Owner name', $value, 2, 120);

        return $this;
    }

    public function setVehicleModel(mixed $value): static
    {
        $this->vehicleModel = $this->cleanText('vehicle_model', 'Vehicle model', $value, 2, 120);

        return $this;
    }

    public function setVehicleTypeId(mixed $value): static
    {
        $this->vehicleTypeId = $this->cleanForeignId('vehicle_type_id', 'vehicle type', $value);

        return $this;
    }

    public function setStatus(mixed $value): static
    {
        $this->status = $this->cleanChoice('status', 'status', $value, self::STATUSES);

        return $this;
    }

    // ---- CrudModel contract -------------------------------------------------

    public function fill(array $input): static
    {
        $this->resetErrors();

        return $this->setPlateNumber($input['plate_number'] ?? '')
            ->setOwnerName($input['owner_name'] ?? '')
            ->setVehicleModel($input['vehicle_model'] ?? '')
            ->setVehicleTypeId($input['vehicle_type_id'] ?? '')
            ->setStatus($input['status'] ?? '');
    }

    protected function toRow(): array
    {
        return [
            'plate_number' => $this->plateNumber,
            'owner_name' => $this->ownerName,
            'vehicle_model' => $this->vehicleModel,
            'vehicle_type_id' => $this->vehicleTypeId,
            'status' => $this->status,
        ];
    }

    public function formValues(): array
    {
        return [
            'plate_number' => $this->plateNumber,
            'owner_name' => $this->ownerName,
            'vehicle_model' => $this->vehicleModel,
            'vehicle_type_id' => $this->vehicleTypeId > 0 ? (string) $this->vehicleTypeId : '',
            'status' => $this->status,
        ];
    }

    protected function hydrate(array $row): static
    {
        $vehicle = new static();
        $vehicle->id = (int) $row['id'];
        $vehicle->plateNumber = (string) $row['plate_number'];
        $vehicle->ownerName = (string) $row['owner_name'];
        $vehicle->vehicleModel = (string) $row['vehicle_model'];
        $vehicle->vehicleTypeId = (int) $row['vehicle_type_id'];
        $vehicle->status = (string) $row['status'];

        return $vehicle;
    }

    /** $filter is a status (Active / Maintenance / Inactive). */
    public function search(string $keyword = '', string $filter = ''): array
    {
        $conditions = [];
        $params = [];

        if ($keyword !== '') {
            $conditions[] = '(v.plate_number ILIKE ? OR v.owner_name ILIKE ? OR v.vehicle_model ILIKE ? OR t.name ILIKE ?)';
            $pattern = $this->like($keyword);
            array_push($params, $pattern, $pattern, $pattern, $pattern);
        }

        if (in_array($filter, self::STATUSES, true)) {
            $conditions[] = 'v.status = ?';
            $params[] = $filter;
        }

        $where = $conditions === [] ? '' : ' WHERE ' . implode(' AND ', $conditions);

        return $this->fetchAll(
            'SELECT v.*, t.name AS vehicle_type
             FROM vehicles v
             JOIN vehicle_types t ON t.id = v.vehicle_type_id' . $where . '
             ORDER BY v.created_at DESC, v.id DESC',
            $params
        );
    }

    /** Only active vehicles may receive fuel. */
    public function allActive(): array
    {
        return $this->fetchAll("SELECT * FROM vehicles WHERE status = 'Active' ORDER BY plate_number ASC");
    }
}
