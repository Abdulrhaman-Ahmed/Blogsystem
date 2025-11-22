<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = '';
$message_type = '';

// delete post
if (isset($_GET['del_id'])) {
    $del_id =$_GET['del_id'];
    $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->execute([$del_id]);
    header('Location: posts.php?deleted=1');
    exit;
}

// Success message
if (isset($_GET['success'])) {
    $message = 'Post created successfully!';
    $message_type = 'success';
} elseif (isset($_GET['updated'])) {
    $message = 'Post updated successfully!';
    $message_type = 'success';
} elseif (isset($_GET['deleted'])) {
    $message = 'Post deleted successfully!';
    $message_type = 'success';
}

$stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC");
$posts = $stmt->fetchAll();
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <div class="page-header-gradient shadow-sm">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h2 mb-0 fw-bold">
                    <i class="bi bi-file-text"></i> Posts Management
                </h1>
                <a href="addpost.php" class="btn btn-add-post">
                    <i class="bi bi-plus-circle"></i> Add New Post
                </a>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card table-card shadow-sm">
            <div class="card-header table-card-header">
                <h5 class="card-title mb-0 fw-bold text-dark">
                    <i class="bi bi-list-ul text-primary"></i> All Posts (<?php echo count($posts); ?>)
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($posts)): ?>
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <h4>No Posts Yet</h4>
                        <p class="mb-3">Start creating amazing content for your blog!</p>
                        <a href="addpost.php" class="btn btn-primary rounded-3">
                            <i class="bi bi-plus-circle"></i> Create Your First Post
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">ID</th>
                                    <th width="30%">Title</th>
                                    <th width="10%">Category ID</th>
                                    <th width="12%">Status</th>
                                    <th width="10%">Views</th>
                                    <th width="13%">Created At</th>
                                    <th width="20%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($posts as $post): ?>
                                    <tr>
                                        <td class="fw-bold text-muted">#<?php echo $post['id']; ?></td>
                                        <td>
                                            <div class="fw-semibold text-dark">
                                                <?php echo $post['title']; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border">
                                                ID: <?php echo $post['category_id']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($post['status'] === 'published'): ?>
                                                <span class="badge badge-status bg-success">
                                                    <i class="bi bi-check-circle"></i> Published
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-status bg-secondary">
                                                    <i class="bi bi-file-earmark"></i> Draft
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="text-muted">
                                                <i class="bi bi-eye"></i> <?php echo number_format($post['views']); ?>
                                            </span>
                                        </td>
                                        <td class="text-muted">
                                            <small>
                                                <i class="bi bi-calendar"></i>
                                                <?php echo date('M j, Y', strtotime($post['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="editpost.php?id=<?php echo $post['id']; ?>"
                                                   class="btn btn-primary">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <a href="posts.php?del_id=<?php echo $post['id']; ?>"
                                                   class="btn btn-danger"
                                                   onclick="return confirm('Are you sure you want to delete this post?')">
                                                    <i class="bi bi-trash"></i> Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>