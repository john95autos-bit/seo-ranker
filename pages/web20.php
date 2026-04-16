<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$db = Database::getInstance()->getConnection();
$campaigns = getCampaigns();
$platforms = getWeb20Platforms();
$pageTitle = 'Web 2.0 Sites';

// Handle tracking
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['track_web20'])) {
    $campaign_id  = (int)$_POST['campaign_id'];
    $platform_url = $db->real_escape_string($_POST['platform_url'] ?? '');
    $platform_name = $db->real_escape_string($_POST['platform_name'] ?? '');
    $post_url     = $db->real_escape_string($_POST['post_url'] ?? '');
    $anchor       = $db->real_escape_string($_POST['anchor_text'] ?? '');
    $da           = (int)$_POST['da'];

    if ($campaign_id && $post_url) {
        $camp = getCampaign($campaign_id);
        $db->query("INSERT INTO backlinks (campaign_id, source_url, source_name, target_url, anchor_text, type, status, da, submitted_at)
            VALUES ($campaign_id, '$post_url', '$platform_name',
            '{$db->real_escape_string($camp['website_url'])}', '$anchor', 'web20', 'live', $da, NOW())");
        $msg = 'saved';
    }
}

include dirname(__DIR__) . '/includes/layout.php';
?>

<?php if (isset($msg)): ?>
<div class="alert alert-success alert-dismissible fade show">
    Web 2.0 backlink tracked successfully!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="alert alert-info mb-4">
    <i class="bi bi-info-circle me-2"></i>
    <strong>How to use:</strong> Create a free blog/site on these platforms, write a helpful article related to your niche,
    and include a natural link back to your website. Then click <strong>"Track Backlink"</strong> to record it.
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-globe me-2"></i>Web 2.0 Platforms (High DA)</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Platform</th>
                    <th>DA</th>
                    <th>Link Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($platforms as $p):
                    $da = (int)$p['da'];
                    $cls = $da >= 60 ? 'da-high' : ($da >= 30 ? 'da-medium' : 'da-low');
                    $linkColor = ['dofollow' => 'success', 'nofollow' => 'secondary', 'mixed' => 'warning'];
                    $lc = $linkColor[$p['link_type']] ?? 'secondary';
                ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= htmlspecialchars($p['name']) ?></div>
                        <small class="text-muted"><?= htmlspecialchars($p['url']) ?></small>
                    </td>
                    <td><span class="da-badge <?= $cls ?>"><?= $da ?></span></td>
                    <td><span class="badge bg-<?= $lc ?>"><?= ucfirst($p['link_type']) ?></span></td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="<?= htmlspecialchars($p['register_url'] ?: $p['url']) ?>" target="_blank" class="btn btn-sm btn-primary">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Create Account
                            </a>
                            <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#trackModal"
                                data-name="<?= htmlspecialchars($p['name']) ?>"
                                data-url="<?= htmlspecialchars($p['url']) ?>"
                                data-da="<?= $da ?>">
                                <i class="bi bi-check2"></i> Track
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tips -->
<div class="card mt-4">
    <div class="card-header"><i class="bi bi-lightbulb me-2 text-warning"></i>Web 2.0 Best Practices</div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <h6 class="fw-semibold">Write Quality Content</h6>
                <p class="text-muted small">Write 300-500+ word articles genuinely related to your niche. Don't just spam links.</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-semibold">Natural Link Placement</h6>
                <p class="text-muted small">Place your link naturally within the article — not in the first sentence or footer.</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-semibold">Vary Anchor Text</h6>
                <p class="text-muted small">Use branded, generic ("click here", "visit site"), and keyword anchors. Never 100% keyword-match.</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-semibold">Add Images & Format Well</h6>
                <p class="text-muted small">Platforms reward well-formatted posts. Add headings, images, and proper structure.</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-semibold">Space Out Your Posts</h6>
                <p class="text-muted small">Don't post on all platforms in one day. Spread it over 2-4 weeks for natural velocity.</p>
            </div>
            <div class="col-md-4">
                <h6 class="fw-semibold">Keep Profiles Active</h6>
                <p class="text-muted small">Log back in occasionally, add new posts — dead profiles with one post look spammy.</p>
            </div>
        </div>
    </div>
</div>

<!-- Track Modal -->
<div class="modal fade" id="trackModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST">
            <input type="hidden" name="track_web20" value="1">
            <input type="hidden" name="platform_name" id="modal_pname">
            <input type="hidden" name="platform_url" id="modal_purl">
            <input type="hidden" name="da" id="modal_pda">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-globe me-2 text-primary"></i>Track Web 2.0 Backlink</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Platform: <strong id="modal_pname_show"></strong></p>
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
                        <label class="form-label fw-semibold">Your Post/Page URL <span class="text-danger">*</span></label>
                        <input type="url" name="post_url" class="form-control" placeholder="https://yourblog.wordpress.com/your-post" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Anchor Text Used</label>
                        <input type="text" name="anchor_text" class="form-control" placeholder="e.g. best running shoes">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-2"></i>Track Backlink</button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('trackModal').addEventListener('show.bs.modal', function(e) {
    var btn = e.relatedTarget;
    document.getElementById('modal_pname').value = btn.dataset.name;
    document.getElementById('modal_pname_show').textContent = btn.dataset.name;
    document.getElementById('modal_purl').value = btn.dataset.url;
    document.getElementById('modal_pda').value = btn.dataset.da;
});
</script>

<?php include dirname(__DIR__) . '/includes/layout_end.php'; ?>
