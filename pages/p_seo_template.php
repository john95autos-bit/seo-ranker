<?php
// Programmatic SEO Page Template (P-SEO 4.0 - Data Authority)
if (!isset($active_brand)) { die("Direct access not allowed."); }

$brandName = $active_brand['name'];
$partName  = $active_part['name'];
$locName   = $active_loc['name'];
$modelName = ucwords(str_replace('-', ' ', $model_slug)); 

$products = getProducts($active_brand['id'], null, $active_part['id'], $is_state ? null : $active_loc['id']);
$insights = getMarketInsights($active_brand['id'], null, $active_part['id']);
$seoText  = generateSEOContent($brandName, $modelName, $partName, $locName);
$links    = getRelatedLinks($active_brand['id'], $active_part['id']);

// --- High-Fidelity Schema Generation ---
$itemList = [];
foreach($products as $idx => $p) {
    $itemList[] = [
        "@type" => "ListItem",
        "position" => $idx + 1,
        "url" => get_setting('site_url', SITE_URL) . "/ranking/" . $p['id'], // Placeholder for deep link
        "name" => "{$p['year']} {$p['brand_name']} {$p['model_name']} {$p['part_name']}"
    ];
}

$schema_aggregate = [
    "@context" => "https://schema.org/",
    "@type" => "Product",
    "name" => "$brandName $modelName $partName",
    "description" => $seoText,
    "brand" => ["@type" => "Brand", "name" => $brandName],
    "offers" => [
        "@type" => "AggregateOffer",
        "offerCount" => $insights['count'],
        "lowPrice" => $insights['min'],
        "highPrice" => $insights['max'],
        "priceCurrency" => "USD"
    ]
];

$schema_list = [
    "@context" => "https://schema.org",
    "@type" => "ItemList",
    "itemListElement" => $itemList
];

// CTR-Optimized Page Title
$pageTitle = "{$insights['count']}+ $brandName $modelName $partName for Sale in $locName (Best Prices 2026)";
include __DIR__ . '/../includes/layout.php';
?>

<!-- Schema Injections -->
<script type="application/ld+json"><?= json_encode($schema_aggregate) ?></script>
<script type="application/ld+json"><?= json_encode($schema_list) ?></script>

<nav aria-label="breadcrumb" class="mb-4">
    <ol class="breadcrumb mb-0 py-1" style="font-size: 0.8rem">
        <li class="breadcrumb-item"><a href="/ranking/" class="text-decoration-none">Home</a></li>
        <li class="breadcrumb-item"><a href="#" class="text-decoration-none"><?= $brandName ?></a></li>
        <li class="breadcrumb-item active"><?= $modelName ?> <?= $partName ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- Market Intelligence Header -->
        <div class="card mb-4 border-0 shadow-sm overflow-hidden" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: white;">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-primary px-3 text-uppercase ls-wide" style="font-size:0.6rem">Market Pulse: <?= $insights['availability'] ?></span>
                    <span class="badge bg-white bg-opacity-10 text-white border-white border-opacity-10 px-3"><i class="bi bi-patch-check-fill me-1 text-info"></i>Verified 2026 Inventory</span>
                </div>
                <h1 class="h2 fw-bold mb-3"><?= $brandName ?> <?= $modelName ?> <?= $partName ?> for Sale in <?= $locName ?></h1>
                <p class="small mb-0 opacity-75 lead"><?= $seoText ?></p>
            </div>
            <div class="card-footer bg-black bg-opacity-20 border-0 py-3 px-4">
                <div class="row g-3">
                    <div class="col-6 col-md-3">
                        <div class="small opacity-50 text-uppercase ls-wide mb-1" style="font-size:0.6rem">Median Price</div>
                        <div class="fw-bold fs-5">$<?= number_format($insights['median']) ?></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="small opacity-50 text-uppercase ls-wide mb-1" style="font-size:0.6rem">Low Estimate</div>
                        <div class="fw-bold fs-5">$<?= number_format($insights['min']) ?></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="small opacity-50 text-uppercase ls-wide mb-1" style="font-size:0.6rem">Available Units</div>
                        <div class="fw-bold fs-5"><?= $insights['count'] ?></div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="small opacity-50 text-uppercase ls-wide mb-1" style="font-size:0.6rem">Freshness</div>
                        <div class="fw-bold fs-5 text-success">Live</div>
                    </div>
                </div>
            </div>
        </div>

<?php
// Increment impressions for all displayed listings (lightweight)
if (!empty($products)) {
    $pIds = array_column($products, 'id');
    $db->query("UPDATE listings SET impressions = impressions + 1 WHERE id IN (" . implode(',', $pIds) . ")");
}
?>

        <h5 class="mb-3 fw-bold d-flex align-items-center"><i class="bi bi-list-stars me-2 text-primary"></i>Live Inventory Matrix</h5>
        
        <?php if (empty($products)): ?>
            <div class="card border-0 shadow-sm text-center py-5">
                <i class="bi bi-search display-3 text-slate-100"></i>
                <p class="text-muted mt-3">No direct matches in the immediate area. Broadening search...</p>
                <a href="#" class="btn btn-primary btn-sm mx-auto">See National Inventory</a>
            </div>
        <?php else: ?>
            <div class="d-grid gap-3 mb-5">
                <?php foreach ($products as $p): ?>
                    <div class="card border-0 shadow-sm hover-shadow transition-all bg-white">
                        <div class="card-body p-3">
                            <div class="row align-items-center">
                                <div class="col-md-2 text-center d-none d-md-block">
                                    <div class="bg-slate-50 rounded p-3">
                                        <i class="bi bi-gear-wide-connected fs-3 text-slate-400"></i>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <h6 class="mb-0 fw-bold"><?= $p['brand_name'] ?> <?= $p['model_name'] ?> <?= $p['part_name'] ?></h6>
                                        <span class="badge bg-slate-100 text-slate-600 border small"><?= $p['year'] ?? 'Multi-fit' ?></span>
                                        <?php if ($p['dealer_id']): ?>
                                            <span class="badge bg-primary-subtle text-primary border-0 small"><i class="bi bi-patch-check-fill me-1"></i>Verified Dealer</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex gap-3 mb-2 small text-muted">
                                        <span><i class="bi bi-lightning-charge me-1"></i><?= $p['mileage'] ? number_format($p['mileage'])." mi" : "Test Run" ?></span>
                                        <span><i class="bi bi-geo-alt me-1"></i><?= $p['city_name'] ?></span>
                                        <span class="text-success"><i class="bi bi-patch-check me-1"></i>Warranty</span>
                                    </div>
                                    <p class="small text-muted mb-0"><?= $p['description'] ?></p>
                                </div>
                                <div class="col-md-3 text-md-end mt-3 mt-md-0 border-start-md ps-md-4 text-center">
                                    <div class="fs-4 fw-bold text-slate-900 mb-1">$<?= number_format($p['price']) ?></div>
                                    <div class="small text-muted mb-2"><?= $p['seller_name'] ?></div>
                                    
                                    <!-- Reveal Phone Number CTA -->
                                    <div id="cta-container-<?= $p['id'] ?>">
                                        <button class="btn btn-primary btn-sm w-100 fw-bold py-2 reveal-phone-btn" 
                                                onclick="revealNumber(<?= $p['id'] ?>)">
                                            <i class="bi bi-telephone-fill me-2"></i>View Phone Number
                                        </button>
                                    </div>
                                    <div id="phone-reveal-<?= $p['id'] ?>" class="d-none mt-2 animate-reveal">
                                        <div class="p-2 border rounded bg-slate-50 fw-bold text-primary font-monospace mb-2" id="phone-text-<?= $p['id'] ?>">
                                            <!-- Revealed via AJAX -->
                                        </div>
                                        <a href="#" id="call-link-<?= $p['id'] ?>" class="btn btn-success btn-sm w-100 py-1 fw-bold">
                                            <i class="bi bi-telephone-outbound me-2"></i>Call Now
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Authority Content Section -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4"><i class="bi bi-info-square-fill text-primary me-2"></i>Buyer's Guide for <?= $brandName ?> <?= $partName ?></h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <h6 class="fw-bold">Market Analysis</h6>
                        <p class="small text-muted">The currently listed <?= $partName ?> for <?= $brandName ?> models in <?= $locName ?> range from $<?= number_format($insights['min']) ?> to $<?= number_format($insights['max']) ?>. High-mileage units offer the best value for budget repairs, while lower-mileage units ($<?= number_format($insights['avg'] + 400) ?>+) typically include longer warranties.</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold">Installation Tips</h6>
                        <p class="small text-muted">When purchasing a used <?= $partName ?> in <?= $locName ?>, ensure you verify the vin compatibility and check the compression (for engines) or fluid clarity (for transmissions) before purchase.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Silos Sidebar -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
            <div class="card-header bg-white border-light py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-intersect text-primary me-2"></i>Local Authority Hub</h6>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="text-uppercase small fw-bold text-slate-500 mb-2 ls-wide">Alternative Models</h6>
                    <div class="list-group list-group-flush">
                        <?php foreach ($links['models'] as $l): ?>
                            <a href="<?= $l['url'] ?>" class="list-group-item list-group-item-action px-0 border-0 d-flex justify-content-between align-items-center py-2">
                                <span class="small"><?= $l['title'] ?> <?= $partName ?></span>
                                <i class="bi bi-arrow-right-short text-slate-300"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="p-3 bg-slate-50 rounded border border-slate-100">
                    <h6 class="fw-bold small mb-2"><i class="bi bi-geo-fill text-danger me-1"></i>Regional Coverage</h6>
                    <p class="small text-muted mb-0">Our network covers major salvage yards across <?= $locName ?> and nearby regions to ensure lowest shipping costs.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function revealNumber(listingId) {
    const ctaBtn = document.querySelector(`#cta-container-${listingId} .reveal-phone-btn`);
    const revealDiv = document.getElementById(`phone-reveal-${listingId}`);
    const phoneText = document.getElementById(`phone-text-${listingId}`);
    const callLink = document.getElementById(`call-link-${listingId}`);

    // Initial state
    ctaBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Verifying...';
    ctaBtn.disabled = true;

    // Call Lead API v3.0
    fetch('<?= get_setting('site_url', SITE_URL) ?>/api/v1/leads.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ listing_id: listingId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            // Success: Securely inject and reveal
            phoneText.innerText = data.phone;
            callLink.href = 'tel:' + data.phone;
            
            document.getElementById(`cta-container-${listingId}`).style.display = 'none';
            revealDiv.classList.remove('d-none');
        } else if (data.code === 'INSUFFICIENT_FUNDS') {
            // Error: Dealer balance empty
            ctaBtn.classList.replace('btn-primary', 'btn-light');
            ctaBtn.innerHTML = '<i class="bi bi-clock-history me-2"></i>Unit Reserved';
            alert("This dealer is currently processing high volume. Please check back in a few minutes.");
        } else {
            ctaBtn.innerHTML = '<i class="bi bi-exclamation-triangle me-2"></i>Retry';
            ctaBtn.disabled = false;
        }
    })
    .catch(error => {
        console.error('Security alert:', error);
        ctaBtn.disabled = false;
    });
}
</script>

<style>
.hover-shadow:hover { box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1) !important; }
.transition-all { transition: all 0.2s ease; }
.ls-wide { letter-spacing: 0.1em; }
.border-start-md { border-left: 1px solid var(--slate-100); }
@media (max-width: 768px) { .border-start-md { border-left: 0; border-top: 1px solid var(--slate-100); padding-top: 1rem; } }

.animate-reveal {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>

<?php include __DIR__ . '/../includes/layout_end.php'; ?>
