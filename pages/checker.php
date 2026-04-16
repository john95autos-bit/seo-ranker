<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/functions.php';

$pageTitle = 'Link Checker';
$results = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['urls'])) {
    $urls = explode("\n", $_POST['urls']);
    $urlMap = [];
    foreach ($urls as $line) {
        $line = trim($line);
        if (empty($line)) continue;
        $parts = explode(',', $line);
        $url = trim($parts[0] ?? '');
        $target = trim($parts[1] ?? 'RankBoost'); // Default to RankBoost if not specified
        
        if (!empty($url)) {
            $status = checkBacklinkLive($url, $target);
            
            // Sync with DB if the link is tracked
            $db->query("UPDATE backlinks SET status = '$status' WHERE source_url = '" . $db->real_escape_string($url) . "'");
            
            $results[] = [
                'url' => $url,
                'target' => $target,
                'status' => $status
            ];
        }
    }
}

include __DIR__ . '/../includes/layout.php';
?>

<div class="row g-4">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-3">Bulk Link Checker</h4>
                <p class="text-muted small">Enter one URL per line, followed by a comma and the text to find (optional). Example: <code>https://example.com, myanchor</code></p>
                
                <form method="POST" class="mb-5">
                    <div class="mb-3">
                        <textarea name="urls" rows="6" class="form-control" placeholder="https://example.com/page1, your-brand-name\nhttps://example.com/page2, second-brand"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary px-4 py-2">
                        <i class="bi bi-shield-check me-2"></i> Run Verification
                    </button>
                </form>

                <?php if (!empty($results)): ?>
                    <h5 class="fw-bold mb-3 d-flex align-items-center"><i class="bi bi-activity text-primary me-2"></i>Scan Results</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th>Source URL</th>
                                    <th>Finder Text</th>
                                    <th>Status Output</th>
                                    <th class="text-end">Result</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($results as $r): ?>
                                    <tr>
                                        <td class="small fw-500 font-monospace"><?= htmlspecialchars($r['url']) ?></td>
                                        <td><span class="badge bg-light text-slate-600 border px-3"><?= htmlspecialchars($r['target']) ?></span></td>
                                        <td><span class="text-muted small">HTTP Verified in Real-time</span></td>
                                        <td class="text-end"><?= statusBadge($r['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/layout_end.php'; ?>
