<?php
// Comparison Template (P-SEO 5.0 - Expert Intelligence)
if (!isset($comp_brand1)) { die("Direct access not allowed."); }

$db = Database::getInstance()->getConnection();

$stats1 = getMarketInsights($comp_brand1['id'], null, $active_part['id']);
$stats2 = getMarketInsights($comp_brand2['id'], null, $active_part['id']);

$r1 = getReliabilityRating($comp_brand1['name'], $stats1['avg'] ?? 80000);
$r2 = getReliabilityRating($comp_brand2['name'], $stats2['avg'] ?? 80000);

$verdict = getComparisonVerdict($comp_brand1['name'], $model1_name, $stats1, $comp_brand2['name'], $model2_name, $stats2, $active_part['name']);

// Get model IDs for compatibility check (simplified lookup)
$m1_id = $db->query("SELECT id FROM models WHERE name = '".str_replace('-', ' ', $model1_name)."' AND brand_id = ".$comp_brand1['id'])->fetch_assoc()['id'] ?? null;
$m2_id = $db->query("SELECT id FROM models WHERE name = '".str_replace('-', ' ', $model2_name)."' AND brand_id = ".$comp_brand2['id'])->fetch_assoc()['id'] ?? null;

$compat1 = getInterchangeModels($m1_id);
$compat2 = getInterchangeModels($m2_id);

include __DIR__ . '/../includes/layout.php';
?>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm mb-4 bg-slate-900 text-white overflow-hidden">
            <div class="card-body p-4 p-md-5 text-center position-relative">
                <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10" style="background-image: url('https://www.transparenttextures.com/patterns/carbon-fibre.png');"></div>
                <span class="badge bg-primary px-3 py-2 mb-3 text-uppercase ls-wide" style="font-size:0.7rem">Expert Data Comparison</span>
                <h1 class="display-6 fw-bold mb-3"><?= $comp_brand1['name'] ?> <?= $model1_name ?> vs <?= $comp_brand2['name'] ?> <?= $model2_name ?></h1>
                <p class="lead opacity-75 mb-0 mx-auto" style="max-width: 700px;">Direct head-to-head analysis of used <?= $active_part['name'] ?> reliability, market pricing, and interchange compatibility.</p>
            </div>
        </div>
    </div>

    <!-- Comparison Cards -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 overflow-hidden">
            <div class="card-header bg-white py-3 border-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><?= $comp_brand1['name'] ?> <?= $model1_name ?></h5>
                <div class="text-warning">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <i class="bi bi-star<?= $i <= floor($r1) ? '-fill' : ($i == ceil($r1) && $r1 != floor($r1) ? '-half' : '') ?>"></i>
                    <?php endfor; ?>
                    <span class="ms-1 small text-muted fw-bold"><?= $r1 ?></span>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="p-3 bg-slate-50 rounded border border-slate-100">
                            <small class="text-muted d-block text-uppercase ls-wide" style="font-size:0.6rem">Market Average</small>
                            <span class="h4 fw-bold text-slate-800">$<?= number_format($stats1['avg']) ?></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-slate-50 rounded border border-slate-100">
                            <small class="text-muted d-block text-uppercase ls-wide" style="font-size:0.6rem">Market Availability</small>
                            <span class="h4 fw-bold text-slate-800"><?= $stats1['count'] ?> Units</span>
                        </div>
                    </div>
                </div>

                <?php if(!empty($compat1)): ?>
                    <div class="alert alert-primary border-0 bg-primary-subtle p-3 mb-4">
                        <h6 class="alert-heading fw-bold small mb-1"><i class="bi bi-info-circle-fill me-2"></i>Interchange Compatibility</h6>
                        <p class="small mb-0">The <?= $active_part['name'] ?> for this model is interchangeable with: <strong><?= implode(', ', $compat1) ?></strong>.</p>
                    </div>
                <?php endif; ?>

                <p class="small text-muted mb-4">The <?= $comp_brand1['name'] ?> drivetrain architecture for the <?= $model1_name ?> platforms is highly regarded in the secondary market. With a reliability score of <?= $r1 ?>/5, it represents a stable investment for long-term vehicle maintenance.</p>
                <a href="<?= SITE_URL ?>/<?= $comp_brand1['slug'] ?>-<?= strtolower(str_replace(' ', '-', $model1_name)) ?>-<?= $active_part['slug'] ?>-for-sale-texas" class="btn btn-slate-900 text-white w-100 fw-bold">Browse <?= $model1_name ?> inventory</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 overflow-hidden">
            <div class="card-header bg-white py-3 border-light d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><?= $comp_brand2['name'] ?> <?= $model2_name ?></h5>
                <div class="text-warning">
                    <?php for($i=1; $i<=5; $i++): ?>
                        <i class="bi bi-star<?= $i <= floor($r2) ? '-fill' : ($i == ceil($r2) && $r2 != floor($r2) ? '-half' : '') ?>"></i>
                    <?php endfor; ?>
                    <span class="ms-1 small text-muted fw-bold"><?= $r2 ?></span>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="p-3 bg-slate-50 rounded border border-slate-100">
                            <small class="text-muted d-block text-uppercase ls-wide" style="font-size:0.6rem">Market Average</small>
                            <span class="h4 fw-bold text-slate-800">$<?= number_format($stats2['avg']) ?></span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 bg-slate-50 rounded border border-slate-100">
                            <small class="text-muted d-block text-uppercase ls-wide" style="font-size:0.6rem">Market Availability</small>
                            <span class="h4 fw-bold text-slate-800"><?= $stats2['count'] ?> Units</span>
                        </div>
                    </div>
                </div>

                <?php if(!empty($compat2)): ?>
                    <div class="alert alert-success border-0 bg-success-subtle p-3 mb-4">
                        <h6 class="alert-heading fw-bold small mb-1"><i class="bi bi-check-circle-fill me-2"></i>Interchange Compatibility</h6>
                        <p class="small mb-0">This unit also fits: <strong><?= implode(', ', $compat2) ?></strong>.</p>
                    </div>
                <?php endif; ?>

                <p class="small text-muted mb-4">When evaluating the <?= $comp_brand2['name'] ?> <?= $model2_name ?>, the data suggests a competitive edge in parts cost. However, the reliability index of <?= $r2 ?>/5 indicates a higher sensitivity to service history compared to its rival.</p>
                <a href="<?= SITE_URL ?>/<?= $comp_brand2['slug'] ?>-<?= strtolower(str_replace(' ', '-', $model2_name)) ?>-<?= $active_part['slug'] ?>-for-sale-texas" class="btn btn-outline-slate-900 w-100 fw-bold">Browse <?= $model2_name ?> inventory</a>
            </div>
        </div>
    </div>

    <!-- Expert Verdict -->
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm mt-4 bg-primary text-white p-4 p-md-5">
            <div class="row align-items-center">
                <div class="col-md-2 text-center text-md-start mb-4 mb-md-0">
                    <div class="bg-white bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="bi bi-award fs-1"></i>
                    </div>
                </div>
                <div class="col-md-10">
                    <h4 class="fw-bold mb-3">The RankingVerdict™ Analysis</h4>
                    <p class="lead mb-0" style="font-size: 1.15rem; line-height: 1.6;"><?= $verdict ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.bg-primary-soft { background-color: rgba(37, 99, 235, 0.1); }
.ls-wide { letter-spacing: 0.075em; }
.btn-slate-900 { background: #0f172a; color: white; border: none; }
.btn-slate-900:hover { background: #1e293b; color: white; }
.btn-outline-slate-900 { border: 2px solid #0f172a; color: #0f172a; }
.btn-outline-slate-900:hover { background: #0f172a; color: white; }
</style>

<?php include __DIR__ . '/../includes/layout_end.php'; ?>
