<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = '';
$message_type = '';

if (isset($_GET['action']) && isset($_GET['id'])) {
    $comment_id = (int) $_GET['id'];
    $action = $_GET['action'];

    if ($action === 'approve') {
        $pdo->prepare("UPDATE comments SET status = 'approved' WHERE id = ?")->execute([$comment_id]);
        header('Location: comments.php?approved=1');
        exit;
    }
    if ($action === 'reject') {
        $pdo->prepare("UPDATE comments SET status = 'rejected' WHERE id = ?")->execute([$comment_id]);
        header('Location: comments.php?rejected=1');
        exit;
    }
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM comments WHERE id = ?")->execute([$comment_id]);
        header('Location: comments.php?deleted=1');
        exit;
    }
}

// Success messages
if (isset($_GET['approved'])) {
    $message = 'Comment approved successfully!';
    $message_type = 'success';
} elseif (isset($_GET['rejected'])) {
    $message = 'Comment rejected successfully!';
    $message_type = 'warning';
} elseif (isset($_GET['deleted'])) {
    $message = 'Comment deleted successfully!';
    $message_type = 'success';
}

$stmt = $pdo->query("SELECT * FROM comments ORDER BY created_at DESC");
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_comments = count($comments);
$pending_comments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'pending'")->fetchColumn();
$approved_comments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'approved'")->fetchColumn();
$rejected_comments = $pdo->query("SELECT COUNT(*) FROM comments WHERE status = 'rejected'")->fetchColumn();
?>








</style>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <div class="page-header-gradient shadow-sm">
            <h1 class="h2 mb-0 fw-bold">
                <i class="bi bi-chat-dots"></i> Comments Management
            </h1>
            <p class="mb-0 opacity-75 mt-2">Review and manage user comments</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show rounded-3 shadow-sm"
                role="alert">
                <i class="bi bi-check-circle"></i> <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card stat-card stat-card-primary shadow-sm text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1 fw-bold"><?php echo $total_comments; ?></h3>
                            <p class="mb-0 opacity-75">Total Comments</p>
                        </div>
                        <div>
                            <i class="bi bi-chat-dots" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card stat-card stat-card-warning shadow-sm text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1 fw-bold"><?php echo $pending_comments; ?></h3>
                            <p class="mb-0 opacity-75">Pending Review</p>
                        </div>
                        <div>
                            <i class="bi bi-clock-history" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card stat-card stat-card-success shadow-sm text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1 fw-bold"><?php echo $approved_comments; ?></h3>
                            <p class="mb-0 opacity-75">Approved</p>
                        </div>
                        <div>
                            <i class="bi bi-check-circle" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card stat-card stat-card-danger shadow-sm text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1 fw-bold"><?php echo $rejected_comments; ?></h3>
                            <p class="mb-0 opacity-75">Rejected</p>
                        </div>
                        <div>
                            <i class="bi bi-x-circle" style="font-size: 3rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comments Table -->
        <div class="card table-card shadow-sm">
            <div class="card-header card-header-gradient">
                <h5 class="card-title mb-0 fw-bold text-dark">
                    <i class="bi bi-list-ul text-primary"></i> All Comments (<?php echo count($comments); ?>)
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($comments)): ?>
                    <div class="empty-state">
                        <i class="bi bi-chat-left-dots"></i>
                        <h4>No Comments Yet</h4>
                        <p class="mb-0">Comments will appear here once users start engaging with your posts!</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="5%">ID</th>
                                    <th width="19%">Name</th>
                                    <th width="36%">Comment</th>
                                    <th width="12%">Status</th>
                                    <th width="13%">Date</th>
                                    <th width="25%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($comments as $comment){ ?>
                                    <tr>
                                        <td class="fw-bold text-muted">#<?php echo $comment['id']; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2"
                                                    style="width: 35px; height: 35px; font-size: 0.9rem;">
                                                    <?php echo strtoupper(substr($comment['name'], 0, 2)); ?>
                                                </div>
                                                <span class="fw-semibold"><?php echo ($comment['name']); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="comment-text text-secondary"
                                                title="<?php echo ($comment['comment']); ?>">
                                                <?php echo ($comment['comment']); ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($comment['status'] == 'approved'): ?>
                                                <span class="badge badge-status bg-success">
                                                    <i class="bi bi-check-circle"></i> Approved
                                                </span>
                                            <?php elseif ($comment['status'] == 'pending'): ?>
                                                <span class="badge badge-status bg-warning">
                                                    <i class="bi bi-clock"></i> Pending
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-status bg-danger">
                                                    <i class="bi bi-x-circle"></i> Rejected
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-muted">
                                            <small>
                                                <i class="bi bi-calendar"></i>
                                                <?php echo date('M j, Y', strtotime($comment['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-1 flex-wrap">
                                                <?php if ($comment['status'] != 'approved'): ?>
                                                    <a href="comments.php?action=approve&id=<?php echo $comment['id']; ?>"
                                                        class="btn btn-sm btn-success">
                                                        <i class="bi bi-check"></i> Approve
                                                    </a>
                                                <?php endif; ?>
                                                <?php if ($comment['status'] != 'rejected'): ?>
                                                    <a href="comments.php?action=reject&id=<?php echo $comment['id']; ?>"
                                                        class="btn btn-sm btn-warning btn-reject">
                                                        <i class="bi bi-x"></i> Reject
                                                    </a>
                                                <?php endif; ?>
                                                <a href="comments.php?action=delete&id=<?php echo $comment['id']; ?>"
                                                    class="btn  btn-danger "
                                                    onclick="return confirm('Are you sure you want to delete this comment?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php }; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</main>

<?php include 'includes/footer.php'; ?>