<?php
/*
 * Search + filter bar shared by every list page.
 * Expects: $toolbar (route, tableId, searchLabel, searchPlaceholder, filterLabel, filterAll),
 *          $search, $filter and optionally $filterOptions (value => label).
 */
$hasFilter = !empty($filterOptions);
?>
<div class="panel-body border-bottom">
    <form method="get" action="index.php" class="row g-3 align-items-end">
        <input type="hidden" name="route" value="<?= e($toolbar['route']) ?>">
        <div class="<?= $hasFilter ? 'col-lg-6' : 'col-lg-9' ?>">
            <label for="search" class="form-label"><?= e($toolbar['searchLabel']) ?></label>
            <div class="input-icon-wrap">
                <i class="bi bi-search"></i>
                <input type="search" class="form-control" id="search" name="search" value="<?= e($search) ?>" placeholder="<?= e($toolbar['searchPlaceholder']) ?>" data-search="<?= e($toolbar['tableId']) ?>">
            </div>
        </div>
        <?php if ($hasFilter): ?>
            <div class="col-md-4 col-lg-3">
                <label for="filter" class="form-label"><?= e($toolbar['filterLabel']) ?></label>
                <select class="form-select" id="filter" name="filter">
                    <option value=""><?= e($toolbar['filterAll']) ?></option>
                    <?php foreach ($filterOptions as $value => $label): ?>
                        <option value="<?= e($value) ?>" <?= (string) $filter === (string) $value ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        <?php endif; ?>
        <div class="<?= $hasFilter ? 'col-md-8 col-lg-3' : 'col-lg-3' ?> d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-2"></i>Filter</button>
            <a href="<?= routeUrl($toolbar['route']) ?>" class="btn btn-outline-secondary" title="Reset filters" aria-label="Reset filters"><i class="bi bi-arrow-counterclockwise"></i></a>
        </div>
    </form>
</div>
