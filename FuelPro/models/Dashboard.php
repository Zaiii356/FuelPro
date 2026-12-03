<?php

declare(strict_types=1);

/** Read-only report model: the numbers shown on the dashboard. */
class Dashboard extends Model
{
    public function metrics(): array
    {
        $today = $this->fetchOne(
            'SELECT COALESCE(SUM(liters), 0) AS liters,
                    COALESCE(SUM(liters * unit_price), 0) AS sales
             FROM fuel_dispensings
             WHERE dispensed_at >= CURRENT_DATE AND dispensed_at < CURRENT_DATE + 1'
        );

        return [
            'today_liters' => (float) $today['liters'],
            'today_sales' => (float) $today['sales'],
            'active_vehicles' => (int) $this->fetchValue("SELECT COUNT(*) FROM vehicles WHERE status = 'Active'"),
            'low_stock' => (int) $this->fetchValue('SELECT COUNT(*) FROM v_fuel_inventory WHERE is_low = TRUE'),
        ];
    }

    public function fuelLevels(): array
    {
        return (new FuelType())->search();
    }

    public function recentDispensings(int $limit = 5): array
    {
        return $this->fetchAll(
            "SELECT d.*, f.name AS fuel_name, v.plate_number, v.owner_name,
                    'FP-' || LPAD(d.id::text, 6, '0') AS reference_no,
                    (d.liters * d.unit_price) AS amount
             FROM fuel_dispensings d
             JOIN fuel_types f ON f.id = d.fuel_type_id
             JOIN vehicles   v ON v.id = d.vehicle_id
             ORDER BY d.dispensed_at DESC, d.id DESC
             LIMIT " . $limit
        );
    }

    public function recentDeliveries(int $limit = 5): array
    {
        return $this->fetchAll(
            'SELECT d.*, f.name AS fuel_name, s.name AS supplier_name
             FROM fuel_deliveries d
             JOIN fuel_types f ON f.id = d.fuel_type_id
             JOIN suppliers  s ON s.id = d.supplier_id
             ORDER BY d.delivered_at DESC, d.id DESC
             LIMIT ' . $limit
        );
    }

    /** Sales of the last 7 days (missing days are filled with 0) with the bar height in percent. */
    public function weeklySales(): array
    {
        $rows = $this->fetchAll(
            'SELECT dispensed_at::date AS sale_date, SUM(liters * unit_price) AS total
             FROM fuel_dispensings
             WHERE dispensed_at >= CURRENT_DATE - 6
             GROUP BY dispensed_at::date'
        );

        $totals = [];

        foreach ($rows as $row) {
            $totals[$row['sale_date']] = (float) $row['total'];
        }

        $week = [];

        for ($offset = 6; $offset >= 0; $offset--) {
            $timestamp = strtotime('-' . $offset . ' days');
            $date = date('Y-m-d', $timestamp);
            $week[] = [
                'date' => $date,
                'label' => date('D', $timestamp),
                'total' => $totals[$date] ?? 0.0,
                'is_today' => $offset === 0,
            ];
        }

        $highest = max(array_column($week, 'total'));

        foreach ($week as &$day) {
            $day['percent'] = $highest > 0 ? max(4, round($day['total'] / $highest * 100, 1)) : 4;
        }
        unset($day);

        return $week;
    }
}
