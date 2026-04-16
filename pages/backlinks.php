<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$db = Database::getInstance()->getConnection();
$campaigns = getCampaigns();

$campaign_id = isset($_GET['campaign_id']) ? (int)$_GET['campaign_id'] : null;
$type        = $_GET['type'] ?? null;
$status      = $_GET['status'] ?? null;
$q           = $_GET['q'] ?? null;
$page        = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit       = 15;
$offset      = ($page - 1) * $limit;

// Handle add backlink manually
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_backlink'])) {
    $data = [
        'campaign_id' => (int)$_POST['campaign_id'],
        'source_url'  => trim($_POST['source_url'] ?? ''),
        'source_name' => trim($_POST['source_name'] ?? ''),
        'target_url'  => trim($_POST['target_url'] ?? ''),
        'anchor_text' => trim($_POST['anchor_text'] ?? ''),
        'type'        => $_POST['type'] ?? 'other',
        'status'      => $_POST['status'] ?? 'submitted',
        'da'          => (int)($_POST['da'] ?? 0),
        'notes'       => trim($_POST['notes'] ?? ''),
    ];
    addBacklink($data);
    header("Location: backlinks.php?msg=added");
    exit;
}

// Handle status update
if (isset($_GET['set_status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $s  = $db->real_escape_string($_GET['set_status']);
    $db->query("UPDATE backlinks SET status='$s', last_checked=NOW() WHERE id=$id");
    header("Location: backlinks.php?msg=updated");
    exit;
}

// Handle delete
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $db->query("DELETE FROM backlinks WHERE id=$id");
    header("Location: backlinks.php?msg=deleted");
    exit;
}

$backlinks = getBacklinks($campaign_id, $type, $status, $q, $limit, $offset);

// Count for pagination
$totalBacklinks = $db->query("SELECT COUNT(*) as c FROM backlinks")->fetch_assoc()['c'];

$pageTitle  = 'All Backlinks';
$topbarAction = '<button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-circle me-1"></i>Add Backlink</button>';

include dirname(__DIR__) . '/includes/layout.php';
?>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= ['added'=>'Backlink added!','updated'=>'Status updated!','deleted'=>'Backlink deleted.'][$_GET['msg']] ?? 'Done!' ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Filters -->
<div class="d-flex gap-2 mb-3 flex-wrap align-items-center">
    <select class="form-select form-select-sm w-auto" onchange="window.location='?campaign_id='+this.value">
        <option value="">All Campaigns</option>
        <?php foreach ($campaigns as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $campaign_id == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select class="form-select form-select-sm w-auto" onchange="window.location='?type='+this.value">
        <option value="">All Types</option>
        <?php foreach (['directory','web20','social','forum','qa','citation','other'] as $t): ?>
            <option value="<?= $t ?>" <?= $type === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
        <?php endforeach; ?>
    </select>
    <select class="form-select form-select-sm w-auto" onchange="window.location='?status='+this.value">
        <option value="">All Statuses</option>
        <?php foreach (['pending','submitted','approved','live','rejected','dead'] as $s): ?>
            <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
    </select>
    <span class="ms-auto text-muted small"><?= $totalBacklinks ?> total backlinks</span>
</div>

<?php if ($q): ?>
<div class="alert alert-info py-2 d-flex justify-content-between align-items-center mb-3">
    <span><i class="bi bi-search me-2"></i>Results for: <strong><?= htmlspecialchars($q) ?></strong></span>
    <a href="?" class="btn btn-sm btn-link text-decoration-none p-0 text-dark opacity-50"><i class="bi bi-x-circle-fill"></i> Clear</a>
</div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><i class="bi bi-link-45deg me-2"></i>Backlinks</div>
    <?php if (empty($backlinks)): ?>
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-link-45deg fs-1 d-block mb-2"></i>
            No backlinks found. Add one manually or track from Directories/Web 2.0 pages.
        </div>
    <?php else: ?>
    <div class="table-responsive pb-5">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Source</th>
                    <th>Anchor Text</th>
                    <th>Type</th>
                    <th>DA</th>
                    <th>Campaign</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($backlinks as $bl):
                    $da = (int)$bl['da'];
                    $cls = $da >= 60 ? 'da-high' : ($da >= 30 ? 'da-medium' : 'da-low');
                ?>
                <tr>
                    <td>
                        <div class="truncate">
                            <i class="bi <?= typeIcon($bl['type']) ?> me-1 text-muted"></i>
                            <a href="<?= htmlspecialchars($bl['source_url']) ?>" target="_blank" class="text-decoration-none">
                                <?= htmlspecialchars($bl['source_name'] ?: parse_url($bl['source_url'], PHP_URL_HOST)) ?>
                            </a>
                        </div>
                        <small class="text-muted truncate d-block" style="font-size:.7rem"><?= htmlspecialchars($bl['source_url']) ?></small>
                    </td>
                    <td><small><?= htmlspecialchars($bl['anchor_text'] ?: '—') ?></small></td>
                    <td><span class="badge badge-fixed"><?= htmlspecialchars(str_replace('_',' ',ucfirst($bl['type'] ?: 'unclassified'))) ?></span></td>
                    <td><span class="da-badge <?= $cls ?>"><?= $da ?: '?' ?></span></td>
                    <td><small class="text-muted"><?= htmlspecialchars($bl['campaign_name']) ?></small></td>
                    <td><?= statusBadge($bl['status']) ?></td>
                    <td><small class="text-muted"><?= date('M j', strtotime($bl['created_at'])) ?></small></td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown" data-bs-boundary="viewport"><i class="bi bi-three-dots"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <?php foreach (['live','submitted','pending','rejected','dead'] as $st): ?>
                                <?php if ($st !== $bl['status']): ?>
                                <li><a class="dropdown-item" href="?set_status=<?= $st ?>&id=<?= $bl['id'] ?>">
                                    Mark as <?= ucfirst($st) ?></a></li>
                                <?php endif; ?>
                                <?php endforeach; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="?delete=1&id=<?= $bl['id'] ?>"
                                    onclick="return confirm('Delete this backlink?')"><i class="bi bi-trash me-2"></i>Delete</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Shared Pagination -->
    <?= renderPagination($totalBacklinks, $limit, $page, "backlinks?campaign_id=$campaign_id&type=$type&status=$status&q=" . urlencode($q)) ?>
    
    <?php endif; ?>
</div>

<!-- Add Backlink Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST">
            <input type="hidden" name="add_backlink" value="1">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Add Backlink Manually</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Campaign <span class="text-danger">*</span></label>
                            <select name="campaign_id" class="form-select" required>
                                <option value="">-- Select --</option>
                                <?php foreach ($campaigns as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Type</label>
                            <select name="type" class="form-select">
                                <?php foreach (['directory','web20','social','forum','qa','citation','other'] as $t): ?>
                                    <option value="<?= $t ?>"><?= ucfirst($t) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Source URL (where your link lives) <span class="text-danger">*</span></label>
                            <input type="url" name="source_url" class="form-control" placeholder="https://example.com/page-with-your-link" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Source Name</label>
                            <input type="text" name="source_name" class="form-control" placeholder="Example.com">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Target URL (your page) <span class="text-danger">*</span></label>
                            <input type="url" name="target_url" class="form-control" placeholder="https://yourstore.com/products/xyz" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">DA (Domain Authority)</label>
                            <input type="number" name="da" class="form-control" min="0" max="100" value="0">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Anchor Text</label>
                            <input type="text" name="anchor_text" class="form-control" placeholder="e.g. buy shoes online">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="submitted">Submitted</option>
                                <option value="live">Live</option>
                                <option value="pending">Pending</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea name="notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Save Backlink</button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include dirname(__DIR__) . '/includes/layout_end.php'; ?>
