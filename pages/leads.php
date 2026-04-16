<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Enterprise Marketplace Insights';
$db = Database::getInstance()->getConnection();

// Metrics calculation for the top dealer
$dealer = $db->query("SELECT * FROM dealers ORDER BY balance DESC LIMIT 1")->fetch_assoc();
$dealer_id = (int)$dealer['id'];

$leads = $db->query("
    SELECT l.*, p.price, b.name as brand, m.name as model, pr.name as part, lc.name as city_name, ls.name as state_name
    FROM leads l
    JOIN listings p ON l.listing_id = p.id
    JOIN brands b ON p.brand_id = b.id
    JOIN models m ON p.model_id = m.id
    JOIN parts pr ON p.part_id = pr.id
    JOIN locations_cities lc ON p.city_id = lc.id
    JOIN locations_states ls ON lc.state_id = ls.id
    WHERE l.dealer_id = $dealer_id
    ORDER BY l.created_at DESC
")->fetch_all(MYSQLI_ASSOC);

// --- Business Intelligence Logic ---
$total_unique = 0;
foreach($leads as $l) if($l['is_unique']) $total_unique++;

$total_spent = $total_unique * 2.50;
$cpl = $total_unique > 0 ? round($total_spent / $total_unique, 2) : 0;

// CTR Logic
$stats = $db->query("SELECT SUM(impressions) as total_imp FROM listings WHERE dealer_id = $dealer_id")->fetch_assoc();
$total_impressions = $stats['total_imp'] ?: 1;
$ctr = round(($total_unique / $total_impressions) * 100, 2);

// Location Heatmap Logic
$location_data = $db->query("
    SELECT lc.name as city_name, ls.name as state_name, COUNT(*) as count, SUM(l.is_unique) * 2.50 as revenue
    FROM leads l
    JOIN listings p ON l.listing_id = p.id
    JOIN locations_cities lc ON p.city_id = lc.id
    JOIN locations_states ls ON lc.state_id = ls.id
    WHERE l.dealer_id = $dealer_id
    GROUP BY lc.name, ls.name
    ORDER BY count DESC LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../includes/layout.php';
?>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="text-muted fw-bold text-uppercase ls-wide" style="font-size:0.65rem">ROI Index</small>
                        <i class="bi bi-graph-up-arrow text-success"></i>
                    </div>
                    <div class="h3 fw-bold mb-1 text-slate-800">$<?= number_format($cpl, 2) ?></div>
                    <div class="small text-muted">Avg. Cost Per Lead (CPL)</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="text-muted fw-bold text-uppercase ls-wide" style="font-size:0.65rem">Demand Score</small>
                        <i class="bi bi-lightning-charge-fill text-warning"></i>
                    </div>
                    <div class="h3 fw-bold mb-1 text-slate-800"><?= $ctr ?>%</div>
                    <div class="small text-muted">Inventory CTR (Unique)</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="text-muted fw-bold text-uppercase ls-wide" style="font-size:0.65rem">Total Spend</small>
                        <i class="bi bi-currency-dollar text-primary"></i>
                    </div>
                    <div class="h3 fw-bold mb-1 text-slate-800">$<?= number_format($total_spent, 2) ?></div>
                    <div class="small text-muted">Lifetime Lead Investment</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-4 bg-slate-900 text-white">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <small class="opacity-50 fw-bold text-uppercase ls-wide" style="font-size:0.65rem">Prepaid Wallet</small>
                        <span class="badge bg-success small">Active</span>
                    </div>
                    <div class="h3 fw-bold mb-1">$<?= number_format($dealer['balance'], 2) ?></div>
                    <div class="small opacity-75">Available Funds</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-4 d-flex align-items-center">
                    <i class="bi bi-list-check me-2 text-primary"></i>
                    Atomic Lead Transparency Ledger
                </h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr class="small text-muted text-uppercase ls-wide">
                                <th>Verification Fingerprint</th>
                                <th>Requested Unit</th>
                                <th>Billing</th>
                                <th class="text-end">Status Rationale</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($leads)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <i class="bi bi-shield-lock display-4 text-slate-100"></i>
                                        <p class="text-muted mt-2">Waiting for first customer verification...</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($leads as $l): ?>
                                    <tr class="<?= $l['is_unique'] ? '' : 'bg-slate-50 opacity-50' ?>">
                                        <td>
                                            <div class="fw-bold text-slate-800 font-monospace" style="font-size:0.75rem">
                                                ID_<?= substr($l['fingerprint'], 0, 10) ?>
                                            </div>
                                            <div class="text-muted small"><?= date('M j, H:i', strtotime($l['created_at'])) ?></div>
                                        </td>
                                        <td>
                                            <div class="small fw-500"><?= $l['brand'] ?> <?= $l['model'] ?></div>
                                            <div class="text-muted small" style="font-size:0.7rem"><?= $l['city_name'] ?>, <?= $l['state_name'] ?></div>
                                        </td>
                                        <td>
                                            <?php if ($l['is_unique']): ?>
                                                <span class="text-success fw-bold">-$2.50</span>
                                            <?php else: ?>
                                                <span class="text-muted small">$0.00</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if ($l['is_unique']): ?>
                                                <span class="badge bg-success-subtle text-success border-0 px-2">Unique Billable</span>
                                            <?php else: ?>
                                                <span class="badge bg-light text-slate-500 border-0 px-2"><?= $l['duplicate_reason'] ?: 'Duplicate' ?></span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-geo-fill me-2 text-danger"></i>Top Demand Locations</h6>
                <div class="d-grid gap-3">
                    <?php foreach ($location_data as $loc): ?>
                        <div class="d-flex align-items-center justify-content-between p-2 bg-slate-50 rounded border border-slate-100">
                            <div>
                                <div class="small fw-bold"><?= $loc['city_name'] ?></div>
                                <div class="text-muted" style="font-size:0.65rem"><?= $loc['count'] ?> Lead Inquiries</div>
                            </div>
                            <div class="text-end">
                                <div class="small text-primary fw-bold">$<?= number_format($loc['revenue'], 2) ?></div>
                                <div class="text-muted" style="font-size:0.65rem">Investment</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm bg-primary text-white p-4">
            <h6 class="fw-bold mb-2">Enterprise Hardening Active</h6>
            <p class="small opacity-75 mb-0">Atomic billing transactions and daily fingerprint rotation are enforced to protect your marketing capital.</p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/layout_end.php'; ?>
