<?php
require_once "../session_config.php";
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'usc'])) {
    header("Location: ../login.php"); exit();
}
require_once "../Election.php";
require_once "admin_sidebar.php";

$electionObj = new Election();
$archivedElections = $electionObj->getArchivedElections();

// Group by Academic Year and Semester
$grouped = [];
foreach ($archivedElections as $e) {
    $ay = $e['academic_year'] ?: 'Unknown Year';
    $sem = $e['semester'] ?: 'Unknown Semester';
    
    if (!isset($grouped[$ay])) {
        $grouped[$ay] = [];
    }
    if (!isset($grouped[$ay][$sem])) {
        $grouped[$ay][$sem] = [];
    }
    $grouped[$ay][$sem][] = $e;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election History — Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        <?php echo getAdminCSS(); ?>
        .history-group { margin-bottom: 40px; }
        .ay-title { font-size: 22px; font-weight: 800; color: var(--primary); margin-bottom: 20px; border-bottom: 2px solid #e2e8f0; padding-bottom: 10px; }
        .sem-title { font-size: 18px; font-weight: 700; color: #4a5568; margin-bottom: 15px; margin-top: 20px; display: flex; align-items: center; gap: 8px; }
        .sem-title svg { width: 20px; height: 20px; fill: var(--gold-dark); }
        .history-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
        .history-card { background: white; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow: hidden; border: 1px solid #e2e8f0; }
        .history-card-header { padding: 18px 20px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: flex-start; }
        .history-card-header h4 { font-size: 16px; font-weight: 700; color: #2d3748; margin-bottom: 5px; line-height: 1.4; }
        .history-card-body { padding: 20px; }
        .history-card-body p { font-size: 13px; color: #718096; margin-bottom: 8px; display: flex; align-items: center; gap: 6px; }
        .history-card-body p svg { width: 14px; height: 14px; fill: currentColor; }
        .history-card-footer { padding: 15px 20px; background: #fdfdfd; border-top: 1px solid #e2e8f0; display: flex; gap: 10px; }
        .btn-view { padding: 8px 16px; border-radius: 6px; background: var(--primary); color: white; text-decoration: none; font-size: 13px; font-weight: 600; text-align: center; flex: 1; }
        .btn-view:hover { background: var(--primary-dark); }
    </style>
</head>
<body>
<div class="layout">
    <?php renderAdminSidebar('history'); ?>

    <main class="main">
        <div class="page-header">
            <h1><svg viewBox="0 0 24 24"><path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg> Election History</h1>
            <p style="color:#718096;font-size:14px;margin-top:5px;">Archived elections grouped by Academic Year and Semester</p>
        </div>

        <?php if (empty($grouped)): ?>
            <div class="card" style="text-align:center;padding:60px;">
                <svg viewBox="0 0 24 24" width="60" height="60" fill="#cbd5e0" style="margin-bottom:15px;"><path d="M13 3c-4.97 0-9 4.03-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42C8.27 19.99 10.51 21 13 21c4.97 0 9-4.03 9-9s-4.03-9-9-9zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z"/></svg>
                <h3 style="color:#4a5568;margin-bottom:10px;">No Archived Elections</h3>
                <p style="color:#a0aec0;font-size:14px;">Ended elections that are archived will appear here.</p>
            </div>
        <?php else: ?>
            <?php foreach ($grouped as $ay => $semesters): ?>
                <div class="history-group">
                    <h2 class="ay-title">Academic Year: <?php echo htmlspecialchars($ay); ?></h2>
                    
                    <?php foreach ($semesters as $sem => $elections): ?>
                        <h3 class="sem-title">
                            <svg viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-1.99.9-1.99 2L3 19c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11z"/></svg>
                            <?php echo htmlspecialchars($sem); ?> Semester
                        </h3>
                        
                        <div class="history-grid">
                            <?php foreach ($elections as $e): ?>
                                <div class="history-card">
                                    <div class="history-card-header">
                                        <h4><?php echo htmlspecialchars($e['title']); ?></h4>
                                        <span class="status-pill pill-ended">Archived</span>
                                    </div>
                                    <div class="history-card-body">
                                        <p><svg viewBox="0 0 24 24"><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8zm.5-13H11v6l5.2 3.2.8-1.3-4.5-2.7V7z"/></svg> <?php echo date('M d, Y', strtotime($e['start_date'])); ?> to <?php echo date('M d, Y', strtotime($e['end_date'])); ?></p>
                                        <p><svg viewBox="0 0 24 24"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/></svg> <?php echo $e['position_count']; ?> Positions, <?php echo $e['candidate_count']; ?> Candidates</p>
                                    </div>
                                    <div class="history-card-footer">
                                        <a href="../results.php?id=<?php echo $e['id']; ?>" class="btn-view">View Final Results</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
