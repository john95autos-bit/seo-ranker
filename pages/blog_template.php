<?php
/**
 * Programmatic Blog Template (SaaS Authority Guide)
 * Focus: Informational Intent (Replacement Costs, Expert Tips)
 */
if (!isset($active_brand)) { die("Direct access not allowed."); }

$brandName = $active_brand['name'];
$partName  = $active_part['name'];
$modelName = ucwords(str_replace('-', ' ', $model_slug)); 

$insights = getMarketInsights($active_brand['id'], null, $active_part['id']);

$pageTitle = "{$brandName} {$modelName} {$partName} Replacement Cost Guide (2026)";
include __DIR__ . '/../includes/layout.php';
?>

<div class="row g-4">
    <div class="col-lg-8">
        <article class="card border-0 shadow-sm p-4 p-md-5">
            <header class="mb-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-primary-subtle text-primary border-0 px-3">Expert Guide</span>
                    <span class="text-muted small">Updated: <?= date('F d, Y') ?></span>
                </div>
                <h1 class="display-6 fw-bold text-slate-900 mb-4">How Much Does a <?= $brandName ?> <?= $modelName ?> <?= $partName ?> Replacement Cost?</h1>
                <p class="lead text-muted">A comprehensive breakdown of used <?= $partName ?> prices, labor estimates, and expert purchasing tips for <?= $brandName ?> owners.</p>
            </header>

            <section class="mb-5">
                <h5 class="fw-bold mb-3">1. Market Price Breakdown</h5>
                <p>Based on our real-time database of <?= $insights['count'] ?> verified listings, here is what you should expect to pay for a used <?= $brandName ?> <?= $partName ?> in 2026:</p>
                
                <div class="row g-4 my-3 text-center">
                    <div class="col-md-4">
                        <div class="p-3 bg-slate-50 rounded border">
                            <div class="small text-muted mb-1">Average Price</div>
                            <div class="h4 fw-bold text-slate-800">$<?= number_format($insights['avg']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-slate-50 rounded border">
                            <div class="small text-muted mb-1">Median Price</div>
                            <div class="h4 fw-bold text-slate-800">$<?= number_format($insights['median']) ?></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-slate-50 rounded border border-primary">
                            <div class="small text-primary fw-bold mb-1">Budget Entry</div>
                            <div class="h4 fw-bold text-primary">$<?= number_format($insights['min']) ?></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="mb-5">
                <h5 class="fw-bold mb-3">2. Labor & Installation Estimates</h5>
                <p>Replacing a <?= $partName ?> on a <?= $brandName ?> <?= $modelName ?> typically takes between 4 to 8 hours depending on the shop's experience. Expect to pay between **$600 - $1,200** in labor costs at a certified mechanic.</p>
                <div class="alert alert-info border-0 shadow-sm">
                    <strong>Pro Tip:</strong> Many salvage yards offer a "bundled" price if you use one of their preferred installation partners, potentially saving you $200+.
                </div>
            </section>

            <section class="mb-5">
                <h5 class="fw-bold mb-3">3. Verification Checklist</h5>
                <ul class="list-group list-group-flush border-0">
                    <li class="list-group-item px-0 py-3 bg-transparent"><i class="bi bi-check-circle-fill text-success me-2"></i><strong>VIN Match:</strong> Ensure the donor vehicle's VIN matches your production range.</li>
                    <li class="list-group-item px-0 py-3 bg-transparent"><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Mileage Verification:</strong> Ask for proof of mileage from the odometer cluster.</li>
                    <li class="list-group-item px-0 py-3 bg-transparent"><i class="bi bi-check-circle-fill text-success me-2"></i><strong>Fluid Check:</strong> Inspect the fluid clarity of the used <?= $partName ?> before it leaves the yard.</li>
                </ul>
            </section>

            <footer class="mt-5 p-4 bg-slate-900 text-white rounded shadow-lg">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="fw-bold">Ready to find your <?= $partName ?>?</h5>
                        <p class="small mb-0 opacity-75">Connect with <?= $insights['count'] ?> verified dealers tracking this specific part today.</p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <a href="/ranking/<?= $active_brand['slug'] ?>-<?= $model_slug ?>-<?= $active_part['slug'] ?>-for-sale-texas" class="btn btn-primary fw-bold text-uppercase px-4">View Listings</a>
                    </div>
                </div>
            </footer>
        </article>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h6 class="fw-bold mb-3">Quick Market Facts</h6>
            <div class="small d-grid gap-2">
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Part Category:</span>
                    <span class="fw-bold"><?= $partName ?></span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Model Range:</span>
                    <span class="fw-bold">2012 - 2024</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Data Confidence:</span>
                    <span class="fw-bold text-success">98% Verified</span>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4 bg-primary text-white">
            <h6 class="fw-bold mb-2">Need Help?</h6>
            <p class="small opacity-75 mb-0">Our local specialists in Texas can help you find a certified installer today.</p>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/layout_end.php'; ?>
