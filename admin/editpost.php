<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

if (!isset($_GET['id'])) {
  header("Location: posts.php");
  exit;
}

$post_id = (int) $_GET['id'];

// Fetch post data
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
  echo "<div class='alert alert-danger m-4'>Post not found!</div>";
  exit;
}

// Update post
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'] ;
  $content = $_POST['content'] ;
  $category_id = $_POST['category_id'] ;
  $status = $_POST['status'] ?? 'draft';

  $image = $post['image'];

  if (!empty($_FILES['image']['name'])) {
    $fileName = time() . '_' . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $fileName);
    $image = $fileName;
  }

  $stmt = $pdo->prepare("UPDATE posts SET title=?, content=?, image=?, category_id=?, status=? WHERE id=?");
  $stmt->execute([$title, $content, $image, $category_id, $status, $post_id]);

  header("Location: posts.php?updated=1");
  exit;
}

// Get categories
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
  <div class="py-4">
    <div class="page-header-gradient shadow-sm">
      <div class="d-flex justify-content-between align-items-center">
        <h1 class="h2 mb-0 fw-bold">
          <i class="bi bi-pencil-square"></i> Edit Post
        </h1>
        <a href="posts.php" class="btn btn-light btn-back">
          <i class="bi bi-arrow-left"></i> Back
        </a>
      </div>
    </div>

    <div class="card form-card shadow-sm">
      <div class="card-header card-header-gradient">
        <h5 class="card-title mb-0 fw-bold text-dark">
          <i class="bi bi-file-earmark-text text-primary"></i> Update Post Information
        </h5>
      </div>
      <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data">
          <div class="row g-4">
            <div class="col-12">
              <label class="form-label">
                <i class="bi bi-type text-primary"></i> Title *
              </label>
              <input type="text" class="form-control" name="title" value="<?php echo $post['title']; ?>"
                placeholder="Enter post title..." required>
            </div>

            <div class="col-12">
              <label class="form-label">
                <i class="bi bi-file-text text-primary"></i> Content *
              </label>
              <textarea class="form-control" name="content" rows="8" placeholder="Write your post content here..."
                required><?php echo $post['content']; ?></textarea>
            </div>

            <div class="col-md-6">
              <label class="form-label">
                <i class="bi bi-folder text-primary"></i> Category *
              </label>
              <select class="form-select" name="category_id" required>
                <?php foreach ($cats as $c): ?>
                  <option value="<?php echo $c['id']; ?>" <?php if ($post['category_id'] == $c['id'])
                       echo 'selected'; ?>>
                    <?php echo $c['name']; ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">
                <i class="bi bi-toggle-on text-primary"></i> Status
              </label>
              <select class="form-select" name="status">
                <option value="draft" <?php if ($post['status'] == 'draft')
                  echo 'selected'; ?>>📝 Draft</option>
                <option value="published" <?php if ($post['status'] == 'published')
                  echo 'selected'; ?>>✅ Published
                </option>
              </select>
            </div>

            <div class="col-12">
              <label class="form-label">
                <i class="bi bi-image text-primary"></i> Current Image
              </label>
              <?php if (!empty($post['image'])): ?>
                <div class="mb-3">
                  <img src="../uploads/<?php echo $post['image']; ?>" class="img-fluid current-image-preview"
                    style="max-width: 300px;">
                </div>
              <?php else: ?>
                <div class="no-image-placeholder mb-3">
                  <i class="bi bi-image fs-1 d-block mb-2"></i>
                  <p class="mb-0 fw-semibold">No image uploaded yet</p>
                </div>
              <?php endif; ?>

              <label class="form-label mt-3">
                <i class="bi bi-cloud-upload text-primary"></i> Upload New Image (Optional)
              </label>
              <div class="custom-file-upload my-3" onclick="document.getElementById('imageInput').click()">
                <i class="bi bi-cloud-upload d-block"></i>
                <p class="mb-2 fw-semibold">Click to upload image</p>
                <p class="text-muted small mb-0">PNG, JPG, JPEG (Max: 5MB)</p>
                <input class="form-control  d-none" type="file" id="imageInput" name="image" accept="image/*"
                  onchange="displayFileName(this)">
                <div class="file-name-display" id="fileNameDisplay"></div>
              </div>
            </div>

            <div class="col-12">
              <button type="submit" class="btn btn-gradient text-white w-100">
                <i class="bi bi-check-circle"></i> Update Post
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>

<script>
  function displayFileName(input) {
    const fileDisplay = document.getElementById('fileNameDisplay');
    if (input.files && input.files[0]) {
      fileDisplay.textContent = '📎 ' + input.files[0].name;
      fileDisplay.style.display = 'block';
    }
  }
</script>

<?php include 'includes/footer.php'; ?>