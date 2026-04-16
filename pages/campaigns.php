<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$db = Database::getInstance()->getConnection();
$action = $_GET['action'] ?? '';
$msg = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name         = trim($db->real_escape_string($_POST['name'] ?? ''));
    $website_url  = trim($db->real_escape_string($_POST['website_url'] ?? ''));
    $website_name = trim($db->real_escape_string($_POST['website_name'] ?? ''));
    $website_desc = trim($db->real_escape_string($_POST['website_desc'] ?? ''));
    $keywords     = trim($db->real_escape_string($_POST['keywords'] ?? ''));

    if ($name && $website_url) {
        $db->query("INSERT INTO campaigns (name, website_url, website_name, website_desc, keywords)
            VALUES ('$name','$website_url','$website_name','$website_desc','$keywords')");
        header('Location: campaigns.php?msg=created');
        exit;
    }
}

// Handle status change
if (isset($_GET['set_status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $s  = $db->real_escape_string($_GET['set_status']);
    $db->query("UPDATE campaigns SET status='$s' WHERE id=$id");
    header('Location: campaigns.php?msg=updated');
    exit;
}

if (isset($_GET['msg'])) $msg = $_GET['msg'];

$pageTitle  = 'Campaigns';
$page       = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit      = 15;
$offset     = ($page - 1) * $limit;

$campaigns  = getCampaigns($limit, $offset);
$totalCampaigns = $db->query("SELECT COUNT(*) as c FROM campaigns")->fetch_assoc()['c'];

$topbarAction = '<a href="campaigns.php?action=new" class="btn btn-sm btn-primary"><i class="bi bi-plus-circle me-1"></i>New Campaign</a>';

include dirname(__DIR__) . '/includes/layout.php';
?>

<?php if ($msg === 'created'): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    Campaign created successfully! Now add backlinks to it.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<?php if ($action === 'new'): ?>
<!-- New Campaign Form -->
<div class="card mb-4">
    <div class="card-header"><i class="bi bi-plus-circle me-2"></i>Create New Campaign</div>
    <div class="card-body">
        <form method="POST">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Campaign Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Holiday Season 2025" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Your Website URL <span class="text-danger">*</span></label>
                    <input type="url" name="website_url" class="form-control" placeholder="https://yourstore.com" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Website / Brand Name</label>
                    <input type="text" name="website_name" class="form-control" placeholder="Your Store Name">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Target Keywords</label>
                    <input type="text" name="keywords" class="form-control" placeholder="buy shoes online, mens running shoes">
                    <small class="text-muted">Comma-separated</small>
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Website Description</label>
                    <textarea name="website_desc" class="form-control" rows="3" placeholder="Brief description of your website (used in directory submissions)"></textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Create Campaign</button>
                    <a href="campaigns.php" class="btn btn-outline-secondary ms-2">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>

<!-- Campaigns List -->
<div class="card">
    <div class="card-header"><i class="bi bi-megaphone me-2"></i>All Campaigns</div>
    <?php if (empty($campaigns)): ?>
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-megaphone fs-1 d-block mb-2"></i>
            No campaigns yet. <a href="?action=new">Create your first campaign</a>
        </div>
    <?php else: ?>
    <div class="table-responsive pb-5">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Campaign</th>
                    <th>Website</th>
                    <th>Keywords</th>
                    <th>Backlinks</th>
                    <th>Live</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($campaigns as $c): ?>
                <tr>
                    <td>
                        <a href="../pages/backlinks.php?campaign_id=<?= $c['id'] ?>" class="text-decoration-none fw-bold text-slate-900 hover-primary">
                            <?= htmlspecialchars($c['name']) ?>
                        </a>
                    </td>
                    <td>
                        <a href="<?= htmlspecialchars($c['website_url']) ?>" target="_blank" class="text-decoration-none truncate d-block">
                            <?= htmlspecialchars($c['website_url']) ?>
                        </a>
                    </td>
                    <td>
                        <?php if ($c['keywords']): ?>
                            <?php foreach (array_slice(explode(',', $c['keywords']), 0, 2) as $kw): ?>
                                <span class="badge badge-fixed mb-1"><?= htmlspecialchars(trim($kw)) ?></span>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>
                    <td><span class="fw-semibold"><?= $c['backlink_count'] ?></span></td>
                    <td><span class="text-success fw-semibold"><?= $c['live_count'] ?></span></td>
                    <td><?= statusBadge($c['status']) ?></td>
                    <td><small class="text-muted"><?= date('M j, Y', strtotime($c['created_at'])) ?></small></td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown" data-bs-boundary="viewport">
                                <i class="bi bi-three-dots"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="../pages/backlinks?campaign_id=<?= $c['id'] ?>"><i class="bi bi-link-45deg me-2"></i>View Backlinks</a></li>
                                <li><a class="dropdown-item" href="../pages/outreach?campaign_id=<?= $c['id'] ?>"><i class="bi bi-envelope me-2"></i>Outreach</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <?php if ($c['status'] !== 'paused'): ?>
                                <li><a class="dropdown-item" href="?set_status=paused&id=<?= $c['id'] ?>"><i class="bi bi-pause-circle me-2"></i>Pause</a></li>
                                <?php else: ?>
                                <li><a class="dropdown-item" href="?set_status=active&id=<?= $c['id'] ?>"><i class="bi bi-play-circle me-2"></i>Activate</a></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Shared Pagination -->
    <?= renderPagination($totalCampaigns, $limit, $page, "campaigns") ?>
    
    <?php endif; ?>
</div>

<?php include dirname(__DIR__) . '/includes/layout_end.php'; ?>
