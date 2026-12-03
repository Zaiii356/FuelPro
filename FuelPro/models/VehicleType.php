<?php

declare(strict_types=1);

/** Read-only lookup table (Car, Van, Truck ...) used by the vehicle form. */
class VehicleType extends Model
{
    public function all(): array
    {
        return $this->fetchAll('SELECT id, name FROM vehicle_types ORDER BY id ASC');
    }
}
