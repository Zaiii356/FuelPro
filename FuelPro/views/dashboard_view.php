<div class="page-header dashboard-page-header">
    <div>
        <span class="eyebrow">STATION OVERVIEW</span>
        <h1 class="page-title">Good day, <?= e(explode(' ', $currentUser['name'])[0]) ?>.</h1>
        <p>Here is what is happening at your fuel station today.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="<?= routeUrl('deliveries/create') ?>" class="btn btn-outline-primary"><i class="bi bi-truck me-2"></i>Record delivery</a>
        <a href="<?= routeUrl('dispensing/create') ?>" class="btn btn-primary"><i class="bi bi-droplet me-2"></i>New dispensing</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="metric-icon blue"><i class="bi bi-droplet-fill"></i></div>
            <div class="metric-content">
                <span>Fuel dispensed today</span>
                <strong><?= liters($metrics['today_liters']) ?></strong>
                <small>Across today's transactions</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="metric-icon green"><i class="bi bi-currency-exchange"></i></div>
            <div class="metric-content">
                <span>Today's sales</span>
                <strong><?= money($metrics['today_sales']) ?></strong>
                <small>Gross dispensing value</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="metric-icon violet"><i class="bi bi-car-front-fill"></i></div>
            <div class="metric-content">
                <span>Active vehicles</span>
                <strong><?= e($metrics['active_vehicles']) ?></strong>
                <small>Ready for fueling</small>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="metric-card">
            <div class="metric-icon <?= $metrics['low_stock'] > 0 ? 'red' : 'amber' ?>"><i class="bi bi-exclamation-triangle-fill"></i></div>
            <div class="metric-content">
                <span>Low stock alerts</span>
                <strong><?= e($metrics['low_stock']) ?></strong>
                <small><?= $metrics['low_stock'] > 0 ? 'Restock needed soon' : 'All levels are healthy' ?></small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-xl-7">
        <div class="panel h-100">
            <div class="panel-header">
                <div>
                    <h2>Inventory levels</h2>
                    <p>Available fuel compared with tank capacity</p>
                </div>
                <?php if (($currentUser['role'] ?? '') === 'admin'): ?>
                    <a href="<?= routeUrl('fuel-types') ?>" class="text-link">Manage fuel <i class="bi bi-arrow-right"></i></a>
                <?php endif; ?>
            </div>
            <div class="inventory-list">
                <?php if ($fuelLevels === []): ?>
                    <div class="empty-state"><i class="bi bi-droplet"></i><p>No fuel types have been added yet.</p></div>
                <?php endif; ?>
                <?php foreach ($fuelLevels as $fuel): ?>
                    <?php
                    $available = (float) $fuel['liters_available'];
                    $capacity = (float) $fuel['capacity_liters'];
                    $percentage = (float) $fuel['fill_percent'];
                    $isLow = (bool) $fuel['is_low'];
                    $barClass = $isLow ? 'bg-danger' : ($percentage < 40 ? 'bg-warning' : 'bg-success');
                    ?>
                    <div class="inventory-item">
                        <div class="inventory-item-top">
                            <div>
                                <strong><?= e($fuel['name']) ?></strong>
                                <small><?= e($fuel['grade']) ?> &middot; <?= money($fuel['unit_price']) ?>/L</small>
                            </div>
                            <div class="text-end">
                                <strong><?= liters($available) ?></strong>
                                <small>of <?= liters($capacity) ?></small>
                            </div>
                        </div>
                        <div class="progress inventory-progress">
                            <div class="progress-bar <?= $barClass ?>" role="progressbar" style="width: <?= $percentage ?>%" aria-valuenow="<?= round($percentage) ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <div class="inventory-meta">
                            <span>Reorder at <?= liters($fuel['reorder_level']) ?></span>
                            <span class="<?= $isLow ? 'text-danger' : 'text-success' ?>"><i class="bi bi-circle-fill me-1"></i><?= $isLow ? 'Low stock' : 'Healthy' ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="panel h-100">
            <div class="panel-header">
                <div>
                    <h2>7-day sales</h2>
                    <p>Daily dispensing value</p>
                </div>
                <span class="soft-badge"><i class="bi bi-calendar-week me-1"></i>Last 7 days</span>
            </div>
            <div class="sales-chart" aria-label="Seven day sales chart">
                <?php foreach ($weekSales as $day): ?>
                    <div class="chart-column <?= $day['is_today'] ? 'is-today' : '' ?>">
                        <div class="chart-value"><?= money($day['total']) ?></div>
                        <div class="chart-track">
                            <div class="chart-bar" style="height: <?= $day['percent'] ?>%"></div>
                        </div>
                        <span><?= e($day['label']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="chart-note"><i class="bi bi-info-circle me-1"></i>Sales are calculated from recorded dispensing liters and unit prices.</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-7">
        <div class="panel h-100">
            <div class="panel-header">
                <div>
                    <h2>Recent dispensing</h2>
                    <p>Latest fuel transactions</p>
                </div>
                <a href="<?= routeUrl('dispensing') ?>" class="text-link">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead><tr><th>Reference</th><th>Vehicle</th><th>Fuel</th><th class="text-end">Amount</th><th>Date</th></tr></thead>
                    <tbody>
                        <?php if ($recentDispensings === []): ?>
                            <tr><td colspan="5"><div class="empty-state compact"><i class="bi bi-receipt"></i><p>No dispensing transactions yet.</p></div></td></tr>
                        <?php endif; ?>
                        <?php foreach ($recentDispensings as $transaction): ?>
                            <tr>
                                <td><span class="reference"><?= e($transaction['reference_no']) ?></span></td>
                                <td><strong><?= e($transaction['plate_number']) ?></strong><small class="d-block text-muted"><?= e($transaction['owner_name']) ?></small></td>
                                <td><?= e($transaction['fuel_name']) ?><small class="d-block text-muted"><?= liters($transaction['liters']) ?></small></td>
                                <td class="text-end fw-semibold"><?= money($transaction['amount']) ?></td>
                                <td><small><?= formatDate($transaction['dispensed_at'], true) ?></small></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-xl-5">
        <div class="panel h-100">
            <div class="panel-header">
                <div>
                    <h2>Recent deliveries</h2>
                    <p>Latest stock replenishment</p>
                </div>
                <a href="<?= routeUrl('deliveries') ?>" class="text-link">View all <i class="bi bi-arrow-right"></i></a>
            </div>
            <div class="delivery-timeline">
                <?php if ($recentDeliveries === []): ?>
                    <div class="empty-state"><i class="bi bi-truck"></i><p>No deliveries recorded yet.</p></div>
                <?php endif; ?>
                <?php foreach ($recentDeliveries as $delivery): ?>
                    <div class="timeline-item">
                        <span class="timeline-icon"><i class="bi bi-truck"></i></span>
                        <div>
                            <strong><?= e($delivery['supplier_name']) ?></strong>
                            <small><?= e($delivery['fuel_name']) ?> &middot; <?= formatDate($delivery['delivered_at'], true) ?></small>
                        </div>
                        <span class="timeline-amount">+<?= liters($delivery['liters']) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
