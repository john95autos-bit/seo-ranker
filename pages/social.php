<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$db = Database::getInstance()->getConnection();
$campaigns = getCampaigns();
$pageTitle = 'Social Profile Backlinks';

$socialPlatforms = [
    ['name' => 'LinkedIn Company Page', 'url' => 'https://linkedin.com/company/add/show/', 'da' => 99, 'type' => 'dofollow', 'tip' => 'Add website URL in Company Info section'],
    ['name' => 'Twitter/X Profile', 'url' => 'https://x.com/settings/profile', 'da' => 95, 'type' => 'nofollow', 'tip' => 'Add website in profile bio'],
    ['name' => 'Facebook Page', 'url' => 'https://www.facebook.com/pages/create', 'da' => 99, 'type' => 'dofollow', 'tip' => 'Add website in About section'],
    ['name' => 'Instagram Business', 'url' => 'https://www.instagram.com', 'da' => 95, 'type' => 'nofollow', 'tip' => 'Add website in profile bio'],
    ['name' => 'Pinterest Business', 'url' => 'https://business.pinterest.com/en/', 'da' => 95, 'type' => 'dofollow', 'tip' => 'Verify website to get dofollow link'],
    ['name' => 'YouTube Channel', 'url' => 'https://www.youtube.com/create_channel', 'da' => 100, 'type' => 'nofollow', 'tip' => 'Add website in channel About section'],
    ['name' => 'Reddit Profile', 'url' => 'https://www.reddit.com/register/', 'da' => 96, 'type' => 'nofollow', 'tip' => 'Link in profile + participate in relevant subreddits'],
    ['name' => 'Quora Profile', 'url' => 'https://www.quora.com', 'da' => 93, 'type' => 'nofollow', 'tip' => 'Add bio + answer questions in your niche'],
    ['name' => 'Medium Profile', 'url' => 'https://medium.com', 'da' => 96, 'type' => 'nofollow', 'tip' => 'Link in bio + publish articles with contextual links'],
    ['name' => 'GitHub Profile', 'url' => 'https://github.com/join', 'da' => 96, 'type' => 'dofollow', 'tip' => 'Add website in profile'],
    ['name' => 'Crunchbase Profile', 'url' => 'https://www.crunchbase.com/add-new', 'da' => 91, 'type' => 'dofollow', 'tip' => 'Create company profile with website link'],
    ['name' => 'AngelList/Wellfound', 'url' => 'https://wellfound.com/company/new', 'da' => 87, 'type' => 'dofollow', 'tip' => 'Create startup profile'],
    ['name' => 'ProductHunt', 'url' => 'https://www.producthunt.com/posts/new', 'da' => 90, 'type' => 'dofollow', 'tip' => 'Launch your product for massive exposure + backlink'],
    ['name' => 'Slideshare', 'url' => 'https://www.slideshare.net', 'da' => 95, 'type' => 'dofollow', 'tip' => 'Upload a presentation related to your niche'],
    ['name' => 'Behance', 'url' => 'https://www.behance.net', 'da' => 91, 'type' => 'dofollow', 'tip' => 'Good for product/design businesses'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['track_social'])) {
    $campaign_id  = (int)$_POST['campaign_id'];
    $source_url   = $db->real_escape_string($_POST['source_url'] ?? '');
    $source_name  = $db->real_escape_string($_POST['source_name'] ?? '');
    $anchor       = $db->real_escape_string($_POST['anchor_text'] ?? '');
    $da           = (int)$_POST['da'];

    if ($campaign_id && $source_url) {
        $camp = getCampaign($campaign_id);
        $target = $db->real_escape_string($camp['website_url']);
        $db->query("INSERT INTO backlinks (campaign_id, source_url, source_name, target_url, anchor_text, type, status, da, submitted_at)
            VALUES ($campaign_id, '$source_url', '$source_name', '$target', '$anchor', 'social', 'live', $da, NOW())");
        $msg = 'saved';
    }
}

include dirname(__DIR__) . '/includes/layout.php';
?>

<?php if (isset($msg)): ?>
<div class="alert alert-success alert-dismissible fade show">
    Social backlink tracked! <a href="backlinks.php?type=social">View in Backlinks</a>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="alert alert-info mb-4">
    <i class="bi bi-info-circle me-2"></i>
    <strong>Social Profile Links:</strong> Create complete, professional profiles on these platforms with your website URL.
    Even nofollow links send traffic and build brand authority. Many of these are dofollow!
</div>

<div class="row g-3">
    <?php foreach ($socialPlatforms as $p):
        $da = $p['da'];
        $cls = $da >= 60 ? 'da-high' : 'da-medium';
        $linkColor = $p['type'] === 'dofollow' ? 'success' : 'secondary';
    ?>
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h6 class="fw-semibold mb-0"><?= htmlspecialchars($p['name']) ?></h6>
                    <span class="da-badge <?= $cls ?>"><?= $da ?></span>
                </div>
                <p class="text-muted small mb-3"><i class="bi bi-lightbulb me-1 text-warning"></i><?= htmlspecialchars($p['tip']) ?></p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-<?= $linkColor ?>"><?= ucfirst($p['type']) ?></span>
                    <div class="d-flex gap-1">
                        <a href="<?= htmlspecialchars($p['url']) ?>" target="_blank" class="btn btn-sm btn-primary">
                            <i class="bi bi-box-arrow-up-right me-1"></i>Create
                        </a>
                        <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#trackModal"
                            data-name="<?= htmlspecialchars($p['name']) ?>"
                            data-da="<?= $da ?>">
                            <i class="bi bi-check2"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<!-- Track Modal -->
<div class="modal fade" id="trackModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST">
            <input type="hidden" name="track_social" value="1">
            <input type="hidden" name="source_name" id="modal_name">
            <input type="hidden" name="da" id="modal_da">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-share me-2 text-info"></i>Track Social Backlink</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Platform: <strong id="modal_name_show"></strong></p>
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
                        <label class="form-label fw-semibold">Your Profile URL <span class="text-danger">*</span></label>
                        <input type="url" name="source_url" class="form-control" placeholder="https://linkedin.com/company/yourcompany" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Anchor Text</label>
                        <input type="text" name="anchor_text" class="form-control" placeholder="e.g. Your Store Name">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-2"></i>Track</button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
document.getElementById('trackModal').addEventListener('show.bs.modal', function(e) {
    var btn = e.relatedTarget;
    document.getElementById('modal_name').value = btn.dataset.name;
    document.getElementById('modal_name_show').textContent = btn.dataset.name;
    document.getElementById('modal_da').value = btn.dataset.da;
});
</script>

<?php include dirname(__DIR__) . '/includes/layout_end.php'; ?>
