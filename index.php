<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Dashboard';
$stats = getStats();
$recentBacklinks = getBacklinks(null, null, null);
$recentBacklinks = array_slice($recentBacklinks, 0, 8);

// Backlink type breakdown
$db = Database::getInstance()->getConnection();
$typeBreakdown = $db->query("SELECT type, COUNT(*) as cnt FROM backlinks GROUP BY type ORDER BY cnt DESC")->fetch_all(MYSQLI_ASSOC);
$statusBreakdown = $db->query("SELECT status, COUNT(*) as cnt FROM backlinks GROUP BY status ORDER BY cnt DESC")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/layout.php';
?>
<!-- 3D Hero Section -->
<div class="row mb-4 animate-on-load">
    <div class="col-12">
        <div class="card glass-card hero-3d-card p-0 overflow-hidden" style="min-height: 280px; position: relative; background: linear-gradient(135deg, rgba(99, 102, 241, 0.1) 0%, rgba(16, 185, 129, 0.05) 100%) !important;">
            <div id="dashboard-3d-scene" style="position: absolute; top: 0; right: 0; width: 50%; height: 100%; pointer-events: none;"></div>
            <div class="p-4 p-md-5 d-flex flex-column justify-content-center" style="width: 55%; min-height: 280px; position: relative; z-index: 10;">
                <span class="badge bg-primary-soft text-primary mb-2 align-self-start px-3 py-2 rounded-pill fw-bold" style="font-size: 0.65rem; letter-spacing: 0.05em;">AI-POWERED SEO LAB</span>
                <h1 class="display-5 fw-800 mb-2 ls-tight">Welcome to the <span class="text-primary">Next Generation</span> of SEO.</h1>
                <p class="text-slate-500 mb-0" style="font-size: 0.95rem; max-width: 450px;">Monitor your backlinks and manage your outreach with immersive 3D diagnostic tools and high-fidelity analytics.</p>
            </div>
        </div>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-2 g-md-3 mb-4">
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= $basePath ?>/pages/backlinks" class="text-decoration-none">
            <div class="card stat-card glow-primary">
                <div class="stat-icon bg-primary-soft text-primary">
                    <i class="bi bi-link-45deg"></i>
                </div>
                <div class="stat-value"><?= number_format($stats['total_backlinks']) ?></div>
                <div class="stat-label text-uppercase small ls-wide">Total Links</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= $basePath ?>/pages/backlinks?status=live" class="text-decoration-none">
            <div class="card stat-card glow-success">
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-value text-success"><?= number_format($stats['live_backlinks']) ?></div>
                <div class="stat-label text-uppercase small ls-wide">Live Now</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= $basePath ?>/pages/backlinks?status=pending" class="text-decoration-none">
            <div class="card stat-card glow-warning">
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div class="stat-value text-warning"><?= number_format($stats['pending']) ?></div>
                <div class="stat-label text-uppercase small ls-wide">In Review</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= $basePath ?>/pages/campaigns" class="text-decoration-none">
            <div class="card stat-card glow-primary">
                <div class="stat-icon bg-info-subtle text-info">
                    <i class="bi bi-megaphone-fill"></i>
                </div>
                <div class="stat-value text-info"><?= number_format($stats['campaigns']) ?></div>
                <div class="stat-label text-uppercase small ls-wide">Campaigns</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= $basePath ?>/pages/outreach?status=accepted" class="text-decoration-none">
            <div class="card stat-card glow-danger">
                <div class="stat-icon bg-danger-subtle text-danger">
                    <i class="bi bi-envelope-paper-heart"></i>
                </div>
                <div class="stat-value text-danger"><?= number_format($stats['outreach']) ?></div>
                <div class="stat-label text-uppercase small ls-wide">Accepted</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl-2">
        <a href="<?= $basePath ?>/pages/directories" class="text-decoration-none">
            <div class="card stat-card glow-secondary">
                <div class="stat-icon bg-secondary-subtle text-secondary">
                    <i class="bi bi-database-fill-check"></i>
                </div>
                <div class="stat-value"><?= number_format($stats['directories']) ?></div>
                <div class="stat-label text-uppercase small ls-wide">Database</div>
            </div>
        </a>
    </div>
</div>

<?= $overdueAlert ?>

<div class="row g-3 mb-4">
    <!-- Quick Actions -->
    <div class="col-md-6 col-lg-4">
        <!-- ... (Action cards remain similar, adjusted column width) ... -->
        <div class="card h-100 overflow-hidden">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Smart Actions</h6>
            </div>
            <div class="card-body d-grid gap-3">
                <a href="<?= $basePath ?>/pages/campaigns?action=new" class="btn btn-primary d-flex align-items-center justify-content-center py-2">
                    <i class="bi bi-plus-circle-fill me-2"></i> Start New Campaign
                </a>
                <div class="row g-2">
                    <div class="col-6">
                        <a href="<?= $basePath ?>/pages/directories.php" class="btn btn-light border w-100 py-2 text-start small">
                            <i class="bi bi-search me-2 text-primary"></i> Directories
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= $basePath ?>/pages/web20.php" class="btn btn-light border w-100 py-2 text-start small">
                            <i class="bi bi-globe-americas me-2 text-success"></i> Web 2.0
                        </a>
                    </div>
                </div>
                <a href="<?= $basePath ?>/pages/outreach.php?action=new" class="btn btn-light border py-2 text-start small">
                    <i class="bi bi-person-plus-fill me-2 text-danger"></i> Add New Outreach Prospect
                </a>
            </div>
        </div>
    </div>

    <!-- Backlink Type Breakdown (Chart.js) -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Traffic Distribution</h6>
            </div>
            <div class="card-body py-0">
                <div style="height: 200px; position: relative;">
                    <canvas id="typeChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Breakdown (Chart.js) -->
    <div class="col-lg-4">
        <div class="card h-100">
            <div class="card-header bg-white py-3 border-0">
                <h6 class="mb-0 fw-bold"><i class="bi bi-activity me-2 text-success"></i>Network Status</h6>
            </div>
            <div class="card-body py-0">
                <div style="height: 200px; position: relative;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js and Initialization -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 10 } } } }
    };

    // 1. Type Distribution Chart
    const typeCtx = document.getElementById('typeChart').getContext('2d');
    new Chart(typeCtx, {
        type: 'doughnut',
        data: {
            labels: <?= json_encode(array_column($typeBreakdown, 'type')) ?>,
            datasets: [{
                data: <?= json_encode(array_column($typeBreakdown, 'cnt')) ?>,
                backgroundColor: ['#6366f1', '#22c55e', '#06b6d4', '#f59e0b', '#ef4444', '#64748b'],
                borderWidth: 0,
                cutout: '70%'
            }]
        },
        options: commonOptions
    });

    // 2. Status Distribution Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'bar',
        data: {
            labels: <?= json_encode(array_column($statusBreakdown, 'status')) ?>,
            datasets: [{
                label: 'Backlinks',
                data: <?= json_encode(array_column($statusBreakdown, 'cnt')) ?>,
                backgroundColor: ['#22c55e', '#f59e0b', '#ef4444'],
                borderRadius: 4
            }]
        },
        options: {
            ...commonOptions,
            scales: {
                y: { beginAtZero: true, grid: { display: false }, ticks: { font: { size: 9 } } },
                x: { grid: { display: false }, ticks: { font: { size: 9 } } }
            },
            plugins: { legend: { display: false } }
        }
    });
});
</script>

<!-- Recent Activity -->
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-primary"></i>Recent Backlink Deployments</h6>
        <a href="<?= $basePath ?>/pages/backlinks.php" class="btn btn-sm btn-light border text-primary fw-bold px-3">View Full History</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recentBacklinks)): ?>
            <div class="text-center py-5">
                <i class="bi bi-link-45deg text-slate-300 display-1 d-block mb-3"></i>
                <p class="text-muted">No deployment activity yet. <a href="<?= $basePath ?>/pages/campaigns.php?action=new" class="fw-bold text-primary">Initialize first campaign &rarr;</a></p>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th class="ps-4">Resource Source</th>
                        <th>Campaign Matrix</th>
                        <th>Class</th>
                        <th class="text-center">DA Authority</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Submission Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentBacklinks as $bl): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="p-2 bg-slate-100 rounded text-slate-500">
                                    <i class="bi <?= typeIcon($bl['type']) ?>"></i>
                                </div>
                                <div>
                                    <a href="<?= htmlspecialchars($bl['source_url']) ?>" target="_blank" class="fw-bold text-slate-900 text-decoration-none hover-primary">
                                        <?= htmlspecialchars($bl['source_name'] ?: parse_url($bl['source_url'], PHP_URL_HOST)) ?>
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td><span class="text-slate-500"><?= htmlspecialchars($bl['campaign_name']) ?></span></td>
                        <td><span class="badge badge-fixed text-capitalize"><?= htmlspecialchars($bl['type'] ?: 'unclassified') ?></span></td>
                        <td class="text-center">
                            <?php
                            $da = (int)$bl['da'];
                            $cls = $da >= 60 ? 'bg-success' : ($da >= 30 ? 'bg-primary' : 'bg-slate-400');
                            ?>
                            <span class="badge rounded-pill <?= $cls ?> shadow-sm px-3"><?= $da ?: '?' ?></span>
                        </td>
                        <td><?= statusBadge($bl['status']) ?></td>
                        <td class="text-end pe-4 text-slate-500 fs-7"><?= date('M j, Y', strtotime($bl['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.ls-wide { letter-spacing: 0.05em; }
.fw-500 { font-weight: 500; }
.hover-primary:hover { color: var(--primary) !important; text-decoration: underline !important; }
.fs-7 { font-size: 0.8rem; }
</style>

<?php include __DIR__ . '/includes/layout_end.php'; ?>
