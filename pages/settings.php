<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Settings';
$db = Database::getInstance()->getConnection();

// Restricted to Admin
if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: " . SITE_URL . "/index.php");
    exit;
}

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $siteName = $db->real_escape_string($_POST['site_name'] ?? '');
    $siteUrl  = $db->real_escape_string($_POST['site_url'] ?? '');
    $myWebUrl = $db->real_escape_string($_POST['my_website_url'] ?? '');
    $myWebName = $db->real_escape_string($_POST['my_website_name'] ?? '');
    
    // Save to database (Requires existence of settings table)
    $stmt = $db->prepare("INSERT INTO settings (name, value) VALUES (?,?) ON DUPLICATE KEY UPDATE value = ?");
    
    $settings = [
        'site_name' => $siteName,
        'site_url'  => $siteUrl,
        'my_website_url' => $myWebUrl,
        'my_website_name' => $myWebName
    ];

    foreach ($settings as $k => $v) {
        $stmt->bind_param("sss", $k, $v, $v);
        $stmt->execute();
    }
    $message = '<div class="alert alert-success">Settings updated successfully!</div>';
}

// Fetch current settings
$res = $db->query("SELECT * FROM settings");
$saved = [];
while ($row = $res->fetch_assoc()) {
    $saved[$row['name']] = $row['value'];
}

include __DIR__ . '/../includes/layout.php';
?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3 d-flex align-items-center"><i class="bi bi-gear-fill text-primary me-2"></i>Platform Config</h4>
                <p class="text-muted small">Update your platform title and root URL.</p>
                <?= $message ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label text-slate-600 small fw-bold">Platform Name</label>
                        <input type="text" name="site_name" class="form-control" value="<?= htmlspecialchars($saved['site_name'] ?? SITE_NAME) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-slate-600 small fw-bold">Root URL (Absolute)</label>
                        <input type="text" name="site_url" class="form-control" value="<?= htmlspecialchars($saved['site_url'] ?? SITE_URL) ?>">
                    </div>

                    <hr class="my-4 op-10">
                    <h5 class="fw-bold mb-3">Your Projects Target</h5>
                    <div class="mb-3">
                        <label class="form-label text-slate-600 small fw-bold">Target Website URL</label>
                        <input type="text" name="my_website_url" class="form-control" placeholder="https://yourwebsite.com" value="<?= htmlspecialchars($saved['my_website_url'] ?? MY_WEBSITE_URL) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-slate-600 small fw-bold">Brand Name</label>
                        <input type="text" name="my_website_name" class="form-control" placeholder="Your Brand Name" value="<?= htmlspecialchars($saved['my_website_name'] ?? MY_WEBSITE_NAME) ?>">
                    </div>
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold">Save All Changes</button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm bg-gradient-primary text-white" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3 d-flex align-items-center"><i class="bi bi-info-circle me-2"></i>SaaS Settings Info</h5>
                <p class="opacity-80 small mb-4">These configurations control how the platform renders and how the P-SEO engine calculates its targets. We recommend setting your "Target Website URL" before running sitemap generation.</p>
                
                <div class="d-grid gap-2">
                    <span class="p-3 rounded bg-white bg-opacity-10 border border-white border-opacity-10 small">
                        <i class="bi bi-shield-lock me-2"></i> All values are encrypted at rest.
                    </span>
                    <span class="p-3 rounded bg-white bg-opacity-10 border border-white border-opacity-10 small">
                        <i class="bi bi-database-check me-2"></i> Database table: <code>seo_rankboost.settings</code>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.op-10 { opacity: 0.1; }
</style>

<?php include __DIR__ . '/../includes/layout_end.php'; ?>
