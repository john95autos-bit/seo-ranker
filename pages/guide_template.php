<?php
// Buyer's Guide Template (P-SEO 2.0)
if (!isset($active_brand)) { die("Direct access not allowed."); }

$insights = getMarketInsights($active_brand['id'], null, $active_part['id']);

$pageTitle = "Buyer's Guide: Best $active_part[name] for $active_brand[name] $model_name";
include __DIR__ . '/../includes/layout.php';
?>

<div class="row g-4 justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm mb-5 bg-gradient-primary text-white overflow-hidden" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <span class="badge bg-white text-primary mb-3 fw-bold ls-wide"><i class="bi bi-patch-check-fill me-1"></i>Official Buyer's Guide</span>
                        <h1 class="display-5 fw-bold mb-3">Best Used <?= $active_part['name'] ?> for your <?= $active_brand['name'] ?> <?= $model_name ?></h1>
                        <p class="lead opacity-90 mb-0">Our expert guide to finding, inspecting, and purchasing the highest quality used <?= $active_part['name'] ?> across the US market.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="bg-primary-soft text-primary p-3 rounded-circle d-inline-block mb-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-tag-fill fs-4"></i>
                    </div>
                    <h6 class="fw-bold">Budget $<?= number_format($insights['min'] - 200) ?> - $<?= number_format($insights['min'] + 400) ?></h6>
                    <p class="small text-muted mb-0">Best for older vehicles where longevity is secondary to immediate functionality.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="bg-success-subtle text-success p-3 rounded-circle d-inline-block mb-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-stars fs-4"></i>
                    </div>
                    <h6 class="fw-bold">Balanced $<?= number_format($insights['avg'] - 100) ?> - $<?= number_format($insights['avg'] + 300) ?></h6>
                    <p class="small text-muted mb-0">Includes a mixture of mileage and often comes with 30-60 day limited warranties.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100 p-4">
                    <div class="bg-info-subtle text-info p-3 rounded-circle d-inline-block mb-3" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-shield-fill-check fs-4"></i>
                    </div>
                    <h6 class="fw-bold">Premium $<?= number_format($insights['max'] - 500) ?>+</h6>
                    <p class="small text-muted mb-0">Lowest mileage units sourced from late-model insurance total-loss vehicles. Premium warranty.</p>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4 mb-4">
            <h5 class="fw-bold mb-4">What to Look for when Buying a <?= $active_brand['name'] ?> <?= $active_part['name'] ?></h5>
            <ol class="list-group list-group-numbered list-group-flush small">
                <li class="list-group-item py-3"><strong>Check the Serial Number:</strong> Ensure it matches your specific engine code.</li>
                <li class="list-group-item py-3"><strong>Inquire about Compression:</strong> For engines, ask for the psi values across all cylinders.</li>
                <li class="list-group-item py-3"><strong>Review Fluid Condition:</strong> Contaminated fluids can indicate core damage.</li>
                <li class="list-group-item py-3"><strong>Validate Warranty Terms:</strong> Never buy a major part without at least a 30-day "startup" guarantee.</li>
            </ol>
        </div>

        <div class="text-center py-4">
            <h5 class="fw-bold mb-3">Ready to find yours?</h5>
            <a href="<?= SITE_URL ?>/<?= $active_brand['slug'] ?>-<?= strtolower(str_replace(' ', '-', $model_name)) ?>-<?= $active_part['slug'] ?>-for-sale-usa" class="btn btn-primary px-5 py-3 fw-bold">View Real-Time Inventory &rarr;</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/layout_end.php'; ?>
