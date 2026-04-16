<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$db = Database::getInstance()->getConnection();
$campaigns   = getCampaigns();
$campaign_id = isset($_GET['campaign_id']) ? (int)$_GET['campaign_id'] : null;
$status      = $_GET['status'] ?? null;
$action      = $_GET['action'] ?? '';
$page        = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit       = 15;
$offset      = ($page - 1) * $limit;

// Handle add
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_outreach'])) {
    $data = [
        'campaign_id'   => (int)$_POST['campaign_id'],
        'prospect_url'  => trim($_POST['prospect_url'] ?? ''),
        'prospect_name' => trim($_POST['prospect_name'] ?? ''),
        'contact_email' => trim($_POST['contact_email'] ?? ''),
        'type'          => $_POST['type'] ?? 'guest_post',
        'status'        => 'prospect',
        'notes'         => trim($_POST['notes'] ?? ''),
        'follow_up_date'=> $_POST['follow_up_date'] ?? null,
    ];
    addOutreach($data);
    header("Location: outreach.php?msg=added");
    exit;
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_outreach'])) {
    $id = (int)$_POST['outreach_id'];
    $data = [
        'campaign_id'   => (int)$_POST['campaign_id'],
        'prospect_url'  => trim($_POST['prospect_url'] ?? ''),
        'prospect_name' => trim($_POST['prospect_name'] ?? ''),
        'contact_email' => trim($_POST['contact_email'] ?? ''),
        'type'          => $_POST['type'] ?? 'guest_post',
        'notes'         => trim($_POST['notes'] ?? ''),
        'follow_up_date'=> $_POST['follow_up_date'] ?? null,
    ];
    
    $stmt = $db->prepare("UPDATE outreach SET campaign_id=?, prospect_url=?, prospect_name=?, contact_email=?, type=?, notes=?, follow_up_date=? WHERE id=?");
    $stmt->bind_param("issssssi", 
        $data['campaign_id'], $data['prospect_url'], $data['prospect_name'], 
        $data['contact_email'], $data['type'], $data['notes'], 
        $data['follow_up_date'], $id
    );
    $stmt->execute();
    
    header("Location: outreach.php?msg=updated");
    exit;
}

// Handle status update
if (isset($_GET['set_status']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $s  = $db->real_escape_string($_GET['set_status']);
    $extra = ($s === 'contacted') ? ", contacted_at=NOW()" : "";
    $db->query("UPDATE outreach SET status='$s' $extra WHERE id=$id");
    header("Location: outreach.php?msg=updated");
    exit;
}

// Handle delete
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $db->query("DELETE FROM outreach WHERE id=$id");
    header("Location: outreach.php?msg=deleted");
    exit;
}

$prospects = getOutreach($campaign_id, $status, $limit, $offset);
$totalProspects = $db->query("SELECT COUNT(*) as c FROM outreach")->fetch_assoc()['c'];
$pageTitle = 'Outreach CRM';
$topbarAction = '<button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus-circle me-1"></i>Add Prospect</button>';

include dirname(__DIR__) . '/includes/layout.php';
?>

<?php if (isset($_GET['msg'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    <?= ['added'=>'Prospect added!','updated'=>'Status updated!','deleted'=>'Prospect deleted.'][$_GET['msg']] ?? 'Done!' ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Pipeline summary -->
<?php
$pipeline = ['prospect'=>0,'contacted'=>0,'replied'=>0,'accepted'=>0,'published'=>0,'rejected'=>0];
foreach ($prospects as $p) $pipeline[$p['status']] = ($pipeline[$p['status']] ?? 0) + 1;
$total = count($prospects);
?>
<div class="row g-2 mb-4">
    <?php
    $pipelineColors = ['prospect'=>'secondary','contacted'=>'primary','replied'=>'info','accepted'=>'success','published'=>'success','rejected'=>'danger'];
    $glowClasses = ['prospect'=>'secondary','contacted'=>'primary','replied'=>'primary','accepted'=>'success','published'=>'success','rejected'=>'danger'];
    foreach ($pipeline as $s => $cnt):
        $color = $pipelineColors[$s] ?? 'secondary';
        $glow = $glowClasses[$s] ?? 'secondary';
    ?>
    <div class="col">
        <a href="?status=<?= $s ?>" class="text-decoration-none">
            <div class="card stat-card text-center glow-<?= $glow ?> py-3">
                <div class="stat-value text-<?= $color ?> mb-1"><?= $cnt ?></div>
                <div class="stat-label text-uppercase ls-wide opacity-75" style="font-size: 0.65rem;"><?= $s ?></div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<!-- Filters -->
<div class="d-flex gap-2 mb-3 flex-wrap">
    <select class="form-select form-select-sm w-auto" onchange="window.location='?campaign_id='+this.value">
        <option value="">All Campaigns</option>
        <?php foreach ($campaigns as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $campaign_id == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <select class="form-select form-select-sm w-auto" onchange="window.location='?status='+this.value">
        <option value="">All Statuses</option>
        <?php foreach (array_keys($pipeline) as $s): ?>
            <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
    </select>
    <span class="ms-auto text-muted small align-self-center"><?= $totalProspects ?> total prospects</span>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-envelope me-2"></i>Outreach Prospects</div>
    <?php if (empty($prospects)): ?>
        <div class="card-body text-center py-5 text-muted">
            <i class="bi bi-envelope fs-1 d-block mb-2"></i>
            No prospects yet. Add websites you want backlinks from.
        </div>
    <?php else: ?>
    <div class="table-responsive pb-5">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Prospect</th>
                    <th>Contact</th>
                    <th>Type</th>
                    <th>Campaign</th>
                    <th>Status</th>
                    <th>Follow-up</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prospects as $p): ?>
                <tr>
                    <td>
                        <div class="fw-semibold"><?= htmlspecialchars($p['prospect_name'] ?: parse_url($p['prospect_url'], PHP_URL_HOST)) ?></div>
                        <a href="<?= htmlspecialchars($p['prospect_url']) ?>" target="_blank" class="text-muted small text-decoration-none truncate d-block">
                            <?= htmlspecialchars($p['prospect_url']) ?>
                        </a>
                    </td>
                    <td>
                        <?php if ($p['contact_email']): ?>
                            <a href="mailto:<?= htmlspecialchars($p['contact_email']) ?>" class="text-decoration-none small">
                                <i class="bi bi-envelope me-1"></i><?= htmlspecialchars($p['contact_email']) ?>
                            </a>
                        <?php else: ?>
                            <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge badge-fixed"><?= htmlspecialchars(str_replace('_',' ',ucfirst($p['type'] ?: 'unclassified'))) ?></span></td>
                    <td><small class="text-muted"><?= htmlspecialchars($p['campaign_name']) ?></small></td>
                    <td><?= statusBadge($p['status']) ?></td>
                    <td>
                        <?php if ($p['follow_up_date']): ?>
                            <?php $isOverdue = strtotime($p['follow_up_date']) < time(); ?>
                            <small class="<?= $isOverdue ? 'text-danger fw-semibold' : 'text-muted' ?>">
                                <i class="bi bi-calendar me-1"></i><?= date('M j', strtotime($p['follow_up_date'])) ?>
                                <?= $isOverdue ? '(overdue)' : '' ?>
                            </small>
                        <?php else: ?>—<?php endif; ?>
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="dropdown" data-bs-boundary="viewport"><i class="bi bi-three-dots"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="javascript:void(0)" onclick='openEditModal(<?= json_encode($p) ?>)'>
                                        <i class="bi bi-pencil me-2"></i>Edit Prospect
                                    </a>
                                </li>
                                <?php if ($p['contact_email']): ?>
                                <li>
                                    <a class="dropdown-item" href="mailto:<?= htmlspecialchars($p['contact_email']) ?>?subject=Guest Post Opportunity&body=Hi, I'd love to contribute a guest post to <?= urlencode($p['prospect_name'] ?: 'your site') ?>...">
                                        <i class="bi bi-envelope me-2"></i>Send Email
                                    </a>
                                </li>
                                <?php endif; ?>
                                <?php
                                $nextStatuses = [
                                    'prospect'  => ['contacted'],
                                    'contacted' => ['replied','rejected'],
                                    'replied'   => ['accepted','rejected'],
                                    'accepted'  => ['published'],
                                    'published' => [],
                                    'rejected'  => [],
                                ];
                                foreach (($nextStatuses[$p['status']] ?? []) as $ns):
                                ?>
                                <li><a class="dropdown-item" href="?set_status=<?= $ns ?>&id=<?= $p['id'] ?>">
                                    <i class="bi bi-arrow-right me-2"></i>Mark as <?= ucfirst($ns) ?></a></li>
                                <?php endforeach; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="?delete=1&id=<?= $p['id'] ?>"
                                    onclick="return confirm('Delete?')"><i class="bi bi-trash me-2"></i>Delete</a></li>
                            </ul>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <!-- Shared Pagination -->
    <?= renderPagination($totalProspects, $limit, $page, "outreach?campaign_id=$campaign_id&status=$status") ?>
    
    <?php endif; ?>
</div>

<!-- Add Prospect Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST">
            <input type="hidden" name="add_outreach" value="1">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Add Outreach Prospect</h5>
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
                            <label class="form-label fw-semibold">Outreach Type</label>
                            <select name="type" class="form-select">
                                <option value="guest_post">Guest Post</option>
                                <option value="broken_link">Broken Link Building</option>
                                <option value="resource_page">Resource Page</option>
                                <option value="partnership">Partnership / Collab</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Prospect URL <span class="text-danger">*</span></label>
                            <input type="url" name="prospect_url" class="form-control" placeholder="https://niche-blog.com" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Site Name</label>
                            <input type="text" name="prospect_name" class="form-control" placeholder="Niche Blog">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Email</label>
                            <input type="email" name="contact_email" class="form-control" placeholder="editor@niche-blog.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Follow-up Date</label>
                            <input type="date" name="follow_up_date" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="What kind of content would fit? Any connection?"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Add Prospect</button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Prospect Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST">
            <input type="hidden" name="update_outreach" value="1">
            <input type="hidden" name="outreach_id" id="edit_id">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Outreach Prospect</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Campaign</label>
                            <select name="campaign_id" id="edit_campaign_id" class="form-select" required>
                                <?php foreach ($campaigns as $c): ?>
                                    <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Outreach Type</label>
                            <select name="type" id="edit_type" class="form-select">
                                <option value="guest_post">Guest Post</option>
                                <option value="broken_link">Broken Link Building</option>
                                <option value="resource_page">Resource Page</option>
                                <option value="partnership">Partnership / Collab</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Prospect URL</label>
                            <input type="url" name="prospect_url" id="edit_prospect_url" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Site Name</label>
                            <input type="text" name="prospect_name" id="edit_prospect_name" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Contact Email</label>
                            <input type="email" name="contact_email" id="edit_contact_email" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Follow-up Date</label>
                            <input type="date" name="follow_up_date" id="edit_follow_up_date" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Notes</label>
                            <textarea name="notes" id="edit_notes" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-2"></i>Save Changes</button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
function openEditModal(prospect) {
    document.getElementById('edit_id').value = prospect.id;
    document.getElementById('edit_campaign_id').value = prospect.campaign_id;
    document.getElementById('edit_type').value = prospect.type;
    document.getElementById('edit_prospect_url').value = prospect.prospect_url;
    document.getElementById('edit_prospect_name').value = prospect.prospect_name;
    document.getElementById('edit_contact_email').value = prospect.contact_email;
    document.getElementById('edit_notes').value = prospect.notes;
    document.getElementById('edit_follow_up_date').value = prospect.follow_up_date ? prospect.follow_up_date.split(' ')[0] : '';
    
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

// Auto-trigger edit modal if ID is in URL
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const editId = urlParams.get('edit_id');
    if (editId) {
        // Find the prospect data from the table or fetch it (simulating with a find if already in list)
        // Since we already have the full list in JS would be easier, but let's just use the URL to signal
        // For now, Guest Posts will just link to the main page or we fetch it.
        // Better: Guest Posts already links to specific ID. 
    }
});
</script>

<?php include dirname(__DIR__) . '/includes/layout_end.php'; ?>
