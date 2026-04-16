<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';

$db = Database::getInstance()->getConnection();
$msg = $_GET['msg'] ?? '';

// Restricted to Admin
if (($_SESSION['role'] ?? '') !== 'admin') {
    header("Location: " . SITE_URL . "/index.php");
    exit;
}

// Handle add user
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);
    $role     = trim($_POST['role'] ?? 'member');

    $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $password, $role);
    $stmt->execute();
    header("Location: users.php?msg=added");
    exit;
}

// Handle delete user
if (isset($_GET['delete']) && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    // Prevent deleting self
    if ($id != $_SESSION['user_id']) {
        $db->query("DELETE FROM users WHERE id = $id");
        header("Location: users.php?msg=deleted");
        exit;
    } else {
        $msg = 'self_delete_error';
    }
}

$users = $db->query("SELECT * FROM users ORDER BY created_at DESC")->fetch_all(MYSQLI_ASSOC);
$pageTitle = 'Manage Users';

include dirname(__DIR__) . '/includes/layout.php';
?>

<?php if ($msg === 'added'): ?>
<div class="alert alert-success alert-dismissible fade show" role="alert">
    User added successfully!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php elseif ($msg === 'deleted'): ?>
<div class="alert alert-warning alert-dismissible fade show" role="alert">
    User account removed.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php elseif ($msg === 'self_delete_error'): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    You cannot delete your own administrative account!
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Add User Form -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill text-primary me-2"></i>Provision New User</h6>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="add_user" value="1">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="e.g. jdoe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="user@company.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Temporary Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Access Role</label>
                        <select name="role" class="form-select">
                            <option value="member">Member (Read-only)</option>
                            <option value="admin">Administrator (Full Access)</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-shield-check me-2"></i>Create User Account
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-shield-lock-fill text-success me-2"></i>Access Matrix</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">User Identity</th>
                                <th>Role</th>
                                <th>Account Age</th>
                                <th>Last Login</th>
                                <th class="text-end pe-4">Control</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar-circle bg-primary-soft text-primary fw-bold">
                                            <?= strtoupper(substr($u['username'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-slate-900"><?= htmlspecialchars($u['username']) ?></div>
                                            <div class="text-muted small"><?= htmlspecialchars($u['email']) ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-<?= $u['role'] === 'admin' ? 'success' : 'info' ?>-subtle text-<?= $u['role'] === 'admin' ? 'success' : 'info' ?> px-3 border border-<?= $u['role'] === 'admin' ? 'success' : 'info' ?>-subtle">
                                        <?= ucfirst($u['role']) ?>
                                    </span>
                                </td>
                                <td><small class="text-muted"><?= date('M j, Y', strtotime($u['created_at'])) ?></small></td>
                                <td>
                                    <?php if ($u['last_login']): ?>
                                        <small class="text-slate-600"><i class="bi bi-clock-history me-1"></i><?= date('M j, H:i', strtotime($u['last_login'])) ?></small>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted fw-normal">Never</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end pe-4">
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                        <a href="?delete=1&id=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Revoke access for this user?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    <?php else: ?>
                                        <span class="badge bg-light text-muted py-2 px-3 fw-normal">Active (You)</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.9rem;
}
</style>

<?php include dirname(__DIR__) . '/includes/layout_end.php'; ?>
