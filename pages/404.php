<?php
// Custom 404 Page (P-SEO 2.0)
$pageTitle = '404 - Not Found';
include __DIR__ . '/../includes/layout.php';
?>

<div class="row justify-content-center py-5">
    <div class="col-lg-7 text-center">
        <div class="display-1 fw-bold text-slate-200 mb-4" style="font-size: 8rem; opacity: 0.5;">404</div>
        <h2 class="fw-bold mb-3 text-slate-900">Oops! That part isn't in our inventory.</h2>
        <p class="text-muted mb-5 lead">The page, comparison, or buyer guide you're looking for might have been moved or hasn't been indexed yet. Let's get you back to the right path.</p>
        
        <div class="card border-0 shadow-sm p-4 mb-5 mx-auto" style="max-width: 500px;">
            <h6 class="fw-bold mb-3 text-start"><i class="bi bi-search me-2 text-primary"></i>Try searching for a specific model:</h6>
            <form action="<?= SITE_URL ?>/pages/backlinks.php" method="GET">
                <div class="input-group">
                    <input type="text" name="q" class="form-control" placeholder="e.g. Ford F150 Engine">
                    <button type="submit" class="btn btn-primary px-4">Search</button>
                </div>
            </form>
        </div>

        <div class="d-flex gap-3 justify-content-center">
            <a href="<?= SITE_URL ?>/index.php" class="btn btn-light border px-4 py-2 fw-bold">
                <i class="bi bi-house-door me-2"></i>Dashboard
            </a>
            <a href="<?= SITE_URL ?>/ford-f150-engine-for-sale-texas" class="btn btn-primary px-4 py-2 fw-bold">
                <i class="bi bi-lightning-charge me-2"></i>Popular Parts
            </a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/layout_end.php'; ?>
