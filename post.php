<?php
require_once 'config/database.php';
$post_id =  $_GET['id'] ;

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ? AND status = 'published'");
$stmt->execute([$post_id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found.");
}

// increase views
$pdo->prepare("UPDATE posts SET views = views + 1 WHERE id = ?")->execute([$post_id]);

// handle comment submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ;
    $email = $_POST['email'];
    $comment = $_POST['comment'];
    if ($name && $email && $comment) {
        $pdo->prepare("INSERT INTO comments (post_id, name, email, comment) VALUES (?, ?, ?, ?)")
            ->execute([$post_id, $name, $email, $comment]);
        header("Location: post.php?id=" . $post_id . "&success=1");
        exit;
    }
}

$success = isset($_GET['success']) ? "Your comment has been submitted and is awaiting approval." : "";

// fetch approved comments
$comments_stmt = $pdo->prepare("SELECT * FROM comments WHERE post_id = ? AND status = 'approved' ORDER BY created_at DESC");
$comments_stmt->execute([$post_id]);
$comments = $comments_stmt->fetchAll();
?>
<?php include("./inc/Header.php") ?>

<nav class="navbar navbar-dark navbar-gradient shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="index.php">✨ My Blog</a>
        <a href="index.php" class="btn btn-outline-light rounded-3 px-4">🏠 Home</a>
    </div>
</nav>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">

            <article class="bg-white rounded-4 shadow-sm p-4 p-md-5 mb-5">
                <h1 class="mb-4 fw-bold display-5"><?= ($post['title']); ?></h1>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <span class="badge post-meta-badge rounded-pill px-3 py-2">
                        📅 <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                    </span>
                    <span class="badge post-meta-badge rounded-pill px-3 py-2">
                        👁️ <?php echo $post['views']; ?> Views
                    </span>
                </div>

                <?php if (!empty($post['image'])): ?>
                    <img src="uploads/<?= ($post['image']); ?>"
                        alt="<?= ($post['title']); ?>"
                        class="img-fluid mb-4 rounded-4 shadow-sm w-100"
                        style="object-fit: cover; max-height: 500px;">
                <?php endif; ?>

                <div class="post-content mb-4 fs-5 lh-lg text-secondary">
                    <?= ($post['content']); ?>
                </div>

                <a href="index.php" class="btn btn-gradient text-white fw-semibold rounded-3 px-4 py-2">
                    ← Back to Posts
                </a>
            </article>

            <!-- Comments Section -->
            <div class="bg-white rounded-4 shadow-sm p-4 p-md-5">
                <h3 class="mb-4 fw-bold">💬 Comments (<?php echo count($comments); ?>)</h3>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success rounded-3 border-0 shadow-sm">
                        ✅ <?php echo $success; ?>
                    </div>
                <?php endif; ?>

                <!-- Comment Form -->
                <form method="POST" class="mb-5">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <input type="text" name="name"
                                   class="form-control rounded-3 border-2 py-2"
                                   placeholder="Your Name" required>
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="email"
                                   class="form-control rounded-3 border-2 py-2"
                                   placeholder="Your Email" required>
                        </div>
                    </div>
                    <textarea name="comment"
                              class="form-control rounded-3 border-2 mb-3"
                              rows="4"
                              placeholder="Write your comment..."
                              required></textarea>
                    <button type="submit" class="btn btn-gradient text-white fw-semibold rounded-3 px-4 py-2">
                        📤 Submit Comment
                    </button>
                </form>

                <!-- Comments List -->
                <div class="mt-4">
                    <?php if (empty($comments)): ?>
                        <div class="text-center text-muted py-5">
                            <div class="fs-1 mb-3">💭</div>
                            <p class="mb-0">No comments yet. Be the first to comment!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($comments as $c): ?>
                            <div class="border rounded-3 p-4 mb-3 comment-card">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 45px; height: 45px; font-size: 1.2rem;">
                                        <?php echo strtoupper(substr($c['name'], 0, 2)); ?>
                                    </div>
                                    <div>
                                        <strong class="d-block fw-bold text-dark"><?= ($c['name']); ?></strong>
                                        <small class="text-muted">
                                            🕐 <?php echo date('F j, Y - g:i A', strtotime($c['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>
                                <p class="mb-0 ms-5 ps-3 text-secondary"><?= ($c['comment']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include("./inc/Footer.php") ?>