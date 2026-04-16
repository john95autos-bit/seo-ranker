<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$db = Database::getInstance()->getConnection();
$category = $_GET['category'] ?? '';
$campaigns = getCampaigns();
$directories = getDirectories($category ?: null);
$pageTitle = 'Directories';

// Handle "Mark as Submitted"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_submitted'])) {
    $campaign_id = (int)$_POST['campaign_id'];
    $dir_id      = (int)$_POST['dir_id'];
    $anchor      = $db->real_escape_string($_POST['anchor_text'] ?? '');

    // Get directory info
    $dir = $db->query("SELECT * FROM directories WHERE id=$dir_id")->fetch_assoc();
    if ($dir && $campaign_id) {
        // Get campaign target URL
        $camp = getCampaign($campaign_id);
        $db->query("INSERT INTO backlinks (campaign_id, source_url, source_name, target_url, anchor_text, type, status, da, submitted_at)
            VALUES ($campaign_id, '{$db->real_escape_string($dir['url'])}', '{$db->real_escape_string($dir['name'])}',
            '{$db->real_escape_string($camp['website_url'])}', '$anchor', 'directory', 'submitted', {$dir['da']}, NOW())");
        echo "<script>alert('Marked as submitted! Track it in All Backlinks.');</script>";
    }
}

$categories = ['' => 'All', 'general' => 'General', 'business' => 'Business', 'ecommerce' => 'Ecommerce', 'social' => 'Social', 'article' => 'Article', 'qa' => 'Q&A'];

include dirname(__DIR__) . '/includes/layout.php';
?>

<!-- Category Filter -->
<div class="d-flex gap-2 mb-3 flex-wrap">
    <?php foreach ($categories as $key => $label): ?>
        <a href="?category=<?= $key ?>" class="btn btn-sm <?= $category === $key ? 'btn-primary' : 'btn-outline-secondary' ?>">
            <?= $label ?>
        </a>
    <?php endforeach; ?>
    <span class="ms-auto text-muted small align-self-center"><?= count($directories) ?> directories found</span>
</div>

<div class="card">
    <div class="card-header">
        <i class="bi bi-folder2-open me-2"></i>Directory Submission List
        <span class="ms-2 text-muted small">Click "Submit" to open the directory, then mark it as submitted to track the backlink</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Directory</th>
                    <th>Category</th>
                    <th>DA</th>
                    <th>Free?</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($directories as $dir):
                    $da = (int)$dir['da'];
                    $cls = $da >= 60 ? 'da-high' : ($da >= 30 ? 'da-medium' : 'da-low');
                ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= htmlspecialchars($dir['name']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($dir['url']) ?></small>
                    </td>
                    <td><span class="badge bg-light text-dark border text-capitalize"><?= htmlspecialchars($dir['category']) ?></span></td>
                    <td><span class="da-badge <?= $cls ?>"><?= $da ?></span></td>
                    <td>
                        <?php if ($dir['is_free']): ?>
                            <span class="badge bg-success">Free</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">Paid</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="d-flex gap-2 align-items-center">
                            <?php $submitUrl = $dir['submit_url'] ?: $dir['url']; ?>
                            <a href="<?= htmlspecialchars($submitUrl) ?>" target="_blank" class="btn btn-sm btn-primary px-3">
                                <i class="bi bi-box-arrow-up-right me-2"></i>Submit
                            </a>
                            <!-- Mark as submitted form -->
                            <button class="btn btn-sm btn-outline-success px-3" data-bs-toggle="modal" data-bs-target="#markModal"
                                data-dir-id="<?= $dir['id'] ?>" data-dir-name="<?= htmlspecialchars($dir['name']) ?>">
                                <i class="bi bi-check2-circle me-1"></i> Track
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Track Submission Modal -->
<div class="modal fade" id="markModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST">
            <input type="hidden" name="mark_submitted" value="1">
            <input type="hidden" name="dir_id" id="modal_dir_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-check-circle me-2 text-success"></i>Track Directory Submission</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>You submitted to: <strong id="modal_dir_name"></strong></p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Campaign</label>
                        <select name="campaign_id" class="form-select" required>
                            <option value="">-- Select Campaign --</option>
                            <?php foreach ($campaigns as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Anchor Text Used</label>
                        <input type="text" name="anchor_text" class="form-control" placeholder="e.g. Buy Shoes Online">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-2"></i>Save & Track</button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('markModal').addEventListener('show.bs.modal', function(e) {
    var btn = e.relatedTarget;
    document.getElementById('modal_dir_id').value = btn.dataset.dirId;
    document.getElementById('modal_dir_name').textContent = btn.dataset.dirName;
});
</script>

<?php include dirname(__DIR__) . '/includes/layout_end.php'; ?>
