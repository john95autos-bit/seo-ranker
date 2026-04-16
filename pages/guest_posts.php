<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Guest Posts';
$posts = getOutreach(null, 'published'); // Show published by default
$accepted = getOutreach(null, 'accepted');
$allPosts = array_merge($posts, $accepted);

include __DIR__ . '/../includes/layout.php';
?>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">Guest Posting CRM</h4>
                        <p class="text-muted small mb-0">Track your outreach successes and published articles.</p>
                    </div>
                    <a href="outreach.php?action=new" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> New Outreach
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Target Site</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th>Last Action</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($allPosts)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <i class="bi bi-journal-check display-4 text-slate-200"></i>
                                        <p class="text-muted mt-2">No guest posts published yet. Start outreach!</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($allPosts as $p): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-slate-900"><?= htmlspecialchars($p['prospect_name']) ?></div>
                                            <div class="small text-muted"><?= htmlspecialchars($p['prospect_url']) ?></div>
                                        </td>
                                        <td>
                                            <div class="small fw-500"><?= htmlspecialchars($p['contact_email']) ?></div>
                                        </td>
                                        <td><?= statusBadge($p['status']) ?></td>
                                        <td>
                                            <div class="small text-muted"><?= date('M j, Y', strtotime($p['created_at'])) ?></div>
                                        </td>
                                        <td class="text-end">
                                            <a href="outreach.php?edit_id=<?= $p['id'] ?>" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/layout_end.php'; ?>
