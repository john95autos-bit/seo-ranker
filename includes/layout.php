<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
// Calculate relative path to root dynamically if needed, 
// but for absolute-style from project root:
$basePath = '/ranking'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?> — <?= htmlspecialchars(get_setting('site_name', SITE_NAME)) ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $basePath ?>/assets/css/style.css?v=1.1.2">
    <!-- Immersive UI Stack -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/0.160.0/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.160.0/examples/js/loaders/GLTFLoader.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
    <script src="https://unpkg.com/@studio-freight/lenis@1.0.33/dist/lenis.min.js"></script>
</head>
<body>
<!-- Immersive Layer -->
<div id="three-bg"></div>

<!-- Mobile Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center justify-content-between">
            <h5 class="mb-0"><i class="bi bi-graph-up-arrow me-2 text-primary"></i><?= htmlspecialchars(get_setting('site_name', SITE_NAME)) ?></h5>
            <button class="btn btn-link text-white d-md-none p-0" id="closeSidebar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <small class="opacity-50">Premium SEO Suite</small>
    </div>
    <nav class="sidebar-nav">
        <!-- ... (Navigation links remain the same) ... -->
        <div class="nav-section">Overview</div>
        <a href="<?= $basePath ?>/" class="nav-link <?= ($currentPage === 'index' || $currentPage === '') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="<?= $basePath ?>/pages/campaigns" class="nav-link <?= $currentPage === 'campaigns' ? 'active' : '' ?>">
            <i class="bi bi-megaphone"></i> Campaigns
        </a>

        <div class="nav-section">Backlinks</div>
        <a href="<?= $basePath ?>/pages/backlinks" class="nav-link <?= $currentPage === 'backlinks' ? 'active' : '' ?>">
            <i class="bi bi-link-45deg"></i> All Backlinks
        </a>
        <a href="<?= $basePath ?>/pages/directories" class="nav-link <?= $currentPage === 'directories' ? 'active' : '' ?>">
            <i class="bi bi-folder2-open"></i> Directories
        </a>
        <a href="<?= $basePath ?>/pages/web20" class="nav-link <?= $currentPage === 'web20' ? 'active' : '' ?>">
            <i class="bi bi-globe"></i> Web 2.0 Sites
        </a>

        <div class="nav-section">Outreach</div>
        <a href="<?= $basePath ?>/pages/outreach" class="nav-link <?= $currentPage === 'outreach' ? 'active' : '' ?>">
            <i class="bi bi-envelope"></i> Outreach CRM
        </a>
        <a href="<?= $basePath ?>/pages/guest_posts" class="nav-link <?= $currentPage === 'guest_posts' ? 'active' : '' ?>">
            <i class="bi bi-pencil-square"></i> Guest Posts
        </a>

        <div class="nav-section">Tools</div>
        <a href="<?= $basePath ?>/pages/checker" class="nav-link <?= $currentPage === 'checker' ? 'active' : '' ?>">
            <i class="bi bi-shield-check"></i> Link Checker
        </a>
        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
        <div class="nav-section">Monetization</div>
        <a href="<?= $basePath ?>/pages/leads" class="nav-link <?= $currentPage === 'leads' ? 'active' : '' ?>">
            <i class="bi bi-currency-dollar text-success"></i> Leads & Revenue
        </a>
        <a href="<?= $basePath ?>/pages/settings" class="nav-link <?= $currentPage === 'settings' ? 'active' : '' ?>">
            <i class="bi bi-gear"></i> Settings
        </a>
        <div class="nav-section">Admin</div>
        <a href="<?= $basePath ?>/pages/users" class="nav-link <?= $currentPage === 'users' ? 'active' : '' ?>">
            <i class="bi bi-people-fill text-primary"></i> Manage Users
        </a>
        <?php endif; ?>

        <div class="nav-section">Session</div>
        <a href="<?= $basePath ?>/logout" class="nav-link text-danger">
            <i class="bi bi-box-arrow-right"></i> Sign Out
        </a>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="topbar">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-link link-dark d-md-none p-0 me-2" id="toggleSidebar">
                <i class="bi bi-list fs-3"></i>
            </button>
            <h4 class="fw-bold mb-0 page-title"><?= htmlspecialchars($pageTitle ?? 'Dashboard') ?></h4>
        </div>
        <div class="d-flex align-items-center gap-2 gap-md-3">
            <span class="badge rounded-pill bg-primary-soft text-primary px-3 py-2 border border-primary-subtle shadow-sm d-none d-sm-inline-block">
                <i class="bi bi-check-circle-fill me-1"></i>Secure
            </span>
            <?php if (!empty($topbarAction)): ?>
                <?= $topbarAction ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="page-body">

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggleBtn = document.getElementById('toggleSidebar');
    const closeBtn = document.getElementById('closeSidebar');

    function toggle() {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
        document.body.classList.toggle('overflow-hidden');
    }

    if(toggleBtn) toggleBtn.addEventListener('click', toggle);
    if(closeBtn) closeBtn.addEventListener('click', toggle);
    if(overlay) overlay.addEventListener('click', toggle);
});
</script>
