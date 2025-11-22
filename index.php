<?php include("./inc/Header.php") ?>



<nav class="navbar navbar-dark navbar-gradient shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3" href="index.php">✨ My Blog</a>
  </div>
</nav>

<div class="hero-gradient text-white py-5 mb-5 shadow-sm">
    <div class="container">
        <h1 class="text-center fw-bold display-4">Latest Posts</h1>
        <p class="text-center mb-0 fs-5 opacity-75">Discover amazing stories and insights</p>
    </div>
</div>

<div class="container mb-5 pb-4">
    <div class="row g-4">
        <?php foreach ($posts as $post): ?>
        <div class="col-lg-4 col-md-6">
            <div class="card border-0 rounded-4 shadow card-hover h-100">
                <div class="overflow-hidden rounded-top-4">
                    <?php if (!empty($post['image'])): ?>
                        <img src="uploads/<?= ($post['image']); ?>"
                             class="card-img-top img-zoom"
                             style="height:240px; object-fit:cover;">
                    <?php else: ?>
                        <div class="placeholder-img d-flex align-items-center justify-content-center text-primary"
                             style="height:240px; font-size:3rem;">
                            📝
                        </div>
                    <?php endif; ?>
                </div>

                <div class="card-body p-4 d-flex flex-column">
                    <h5 class="card-title fw-bold fs-5 mb-2">
                        <?= ($post['title']); ?>
                    </h5>

                    <p class="text-primary fw-semibold small mb-3">
                        📅 <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                    </p>

                    <p class="card-text text-secondary flex-grow-1 mb-3">
                        <?php echo mb_substr(strip_tags($post['content']), 0, 120) . "..."; ?>
                    </p>

                    <a href="post.php?id=<?php echo $post['id']; ?>"
                       class="btn btn-gradient text-white fw-semibold rounded-3 py-2 mt-auto w-100">
                        Read More →
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (empty($posts)): ?>
        <div class="col-12 text-center py-5 text-muted">
            <div class="display-1 mb-3">📭</div>
            <h3>No Posts Yet</h3>
            <p>Check back soon for new content!</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include("./inc/Footer.php") ?>