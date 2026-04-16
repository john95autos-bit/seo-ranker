<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'API Gateway Management';
$db = Database::getInstance()->getConnection();

// Admin Only
if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: " . SITE_URL . "/index.php");
    exit;
}

// Handle Key Generation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_key'])) {
    $owner = $db->real_escape_string($_POST['owner_name'] ?? 'System');
    $desc  = $db->real_escape_string($_POST['description'] ?? '');
    $newKey = 'rb_' . bin2hex(random_bytes(16));
    
    $db->query("INSERT INTO api_subscriptions (api_key, owner_name, description, status) VALUES ('$newKey', '$owner', '$desc', 'active')");
    $msg = "New API key generated successfully!";
}

// Handle Revoke
if (isset($_GET['revoke']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $db->query("UPDATE api_subscriptions SET status = 'revoked' WHERE id = $id");
    header("Location: api_keys.php?msg=revoked");
    exit;
}

$keys = $db->query("SELECT * FROM api_subscriptions ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/../includes/layout.php';
?>

<?php if (isset($msg) || isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?= $msg ?? ($_GET['msg'] === 'revoked' ? 'Key revoked successfully!' : 'Done!') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm overflow-hidden">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-key-fill text-primary me-2"></i>Active Provisioning Keys</h6>
                <span class="badge bg-slate-100 text-slate-500 border"><?= count($keys) ?> Total Keys</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr class="small text-muted text-uppercase ls-wide">
                            <th>Key Identifier</th>
                            <th>Owner/Project</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($keys)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <p class="text-muted mb-0">No API keys registered yet.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($keys as $k): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <code class="bg-slate-50 p-1 px-2 rounded small text-primary fw-bold" id="key-<?= $k['id'] ?>"><?= $k['api_key'] ?></code>
                                            <button class="btn btn-sm btn-link text-slate-400 p-0" onclick="copyToClipboard('<?= $k['api_key'] ?>', this)">
                                                <i class="bi bi-clipboard"></i>
                                            </button>
                                        </div>
                                        <div class="small text-muted mt-1" style="font-size: 0.7rem;"><?= htmlspecialchars($k['description']) ?></div>
                                    </td>
                                    <td><span class="fw-500"><?= htmlspecialchars($k['owner_name']) ?></span></td>
                                    <td><?= statusBadge($k['status']) ?></td>
                                    <td><small class="text-muted"><?= date('M j, Y', strtotime($k['created_at'])) ?></small></td>
                                    <td class="text-end">
                                        <?php if ($k['status'] === 'active'): ?>
                                            <a href="?revoke=1&id=<?= $k['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Revoke this key? All connected clients will lose access.')">
                                                <i class="bi bi-shield-slash"></i>
                                            </a>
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

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><i class="bi bi-plus-circle me-2 text-primary"></i>Provision New Key</h6>
                <p class="text-muted small mb-4">API keys provide full administrative access to your SEO data silos. Keep them secure.</p>
                <form method="POST">
                    <input type="hidden" name="generate_key" value="1">
                    <div class="mb-3">
                        <label class="form-label text-slate-600 small fw-bold">Owner / Project Name</label>
                        <input type="text" name="owner_name" class="form-control" placeholder="e.g. Mobile App" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-slate-600 small fw-bold">Description (Optional)</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="What is this key for?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                        <i class="bi bi-lightning-fill me-2"></i>Generate Access Key
                    </button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm bg-slate-900 text-white p-4">
            <h6 class="fw-bold mb-2"><i class="bi bi-shield-check me-2 text-success"></i>Security Note</h6>
            <p class="small opacity-75 mb-0">All API keys are restricted to the <code>v1/</code> namespace and require <code>X-API-KEY</code> header authentication for every request.</p>
        </div>
    </div>
</div>

<script>
function copyToClipboard(text, btn) {
    navigator.clipboard.writeText(text).then(() => {
        const icon = btn.querySelector('i');
        icon.classList.replace('bi-clipboard', 'bi-check-lg');
        icon.classList.add('text-success');
        setTimeout(() => {
            icon.classList.replace('bi-check-lg', 'bi-clipboard');
            icon.classList.remove('text-success');
        }, 2000);
    });
}
</script>

<?php include __DIR__ . '/../includes/layout_end.php'; ?>
