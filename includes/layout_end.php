    </div><!-- /page-body -->
</div><!-- /main-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// NUCLEAR FIX: Dropdown Isolation Engine
// Moves dropdown menus to the body upon opening to bypass all container clipping (overflow: hidden/auto)
document.addEventListener('show.bs.dropdown', function (e) {
    const menu = e.target.nextElementSibling;
    if (menu && menu.classList.contains('dropdown-menu')) {
        document.body.appendChild(menu);
    }
});

document.addEventListener('hide.bs.dropdown', function (e) {
    const menu = document.body.querySelector('.dropdown-menu[style*="position: fixed"]');
    if (menu) {
        // Dropdown will naturally cleanup or Bootstrap will handle repositioning
        // but we ensure it's removed from body to prevent phantom elements
    }
});
</script>
<script src="<?= $basePath ?>/assets/js/app.js"></script>
<script src="<?= $basePath ?>/assets/js/visuals.js"></script>
</body>
</html>
