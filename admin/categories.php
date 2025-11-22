<?php
require_once '../config/database.php';
include 'includes/header.php';
include 'includes/sidebar.php';

$message = '';
$message_type = '';

if (isset($_POST['add_category'])) {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if (empty($name)) {
        $message = 'Category name is required!';
        $message_type = 'danger';
    } else {
        $stmt = $pdo->prepare("INSERT INTO categories (name, description) VALUES (?, ?)");
        $stmt->execute([$name, $description]);
        header('Location: categories.php?added=1');
        exit;
    }
}

if (isset($_GET['del_id'])) {
    $del_id = (int) $_GET['del_id'];
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$del_id]);
    header('Location: categories.php?deleted=1');
    exit;
}

// update category
if (isset($_POST['update_category']) && isset($_GET['edit_id'])) {
    $edit_id = (int) $_GET['edit_id'];
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if (empty($name)) {
        $message = 'Category name is required!';
        $message_type = 'danger';
    } else {
        $stmt = $pdo->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
        $stmt->execute([$name, $description, $edit_id]);
        header('Location: categories.php?updated=1');
        exit;
    }
}

// Success messages
if (isset($_GET['added'])) {
    $message = 'Category added successfully!';
    $message_type = 'success';
} elseif (isset($_GET['updated'])) {
    $message = 'Category updated successfully!';
    $message_type = 'success';
} elseif (isset($_GET['deleted'])) {
    $message = 'Category deleted successfully!';
    $message_type = 'success';
}

$stmt = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC");
$categories = $stmt->fetchAll();
?>



<main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <div class="py-4">
        <div class="page-header-gradient shadow-sm">
            <h1 class="h2 mb-0 fw-bold">
                <i class="bi bi-tags"></i> Category Management
            </h1>
            <p class="mb-0 opacity-75 mt-2">Organize your blog posts with categories</p>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <i class="bi bi-<?php echo $message_type == 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Add Category Form -->
        <div class="card form-card shadow-sm mb-4">
            <div class="card-header card-header-gradient card-header-add">
                <h5 class="card-title mb-0 fw-bold text-dark">
                    <i class="bi bi-plus-circle text-success"></i> Add New Category
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">
                            <i class="bi bi-tag text-success"></i> Category Name *
                        </label>
                        <input type="text"
                               class="form-control"
                               name="name"
                               placeholder="Enter category name..."
                               required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">
                            <i class="bi bi-text-paragraph text-success"></i> Description
                        </label>
                        <input type="text"
                               class="form-control"
                               name="description"
                               placeholder="Enter description...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary   w-100" name="add_category">
                            <i class="bi bi-plus-circle"></i> Add
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Categories Table -->
        <div class="card table-card shadow-sm mb-4">
            <div class="card-header card-header-gradient">
                <h5 class="card-title mb-0 fw-bold text-dark">
                    <i class="bi bi-list-ul text-primary"></i> All Categories (<?php echo count($categories); ?>)
                </h5>
            </div>
            <div class="card-body p-0">
                <?php if (empty($categories)): ?>
                    <div class="empty-state">
                        <i class="bi bi-folder-x"></i>
                        <h4>No Categories Yet</h4>
                        <p class="mb-0">Start by adding your first category above!</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="8%">ID</th>
                                    <th width="25%">Name</th>
                                    <th width="35%">Description</th>
                                    <th width="17%">Created At</th>
                                    <th width="15%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $category){ ?>
                                    <tr>
                                        <td class="fw-bold text-muted">#<?php echo $category['id']; ?></td>
                                        <td>
                                            <span class="badge bg-primary px-3 py-2 fs-6">
                                                <i class="bi bi-tag"></i> <?php echo   ($category['name']); ?>
                                            </span>
                                        </td>
                                        <td class="text-secondary">
                                            <?php echo   ($category['description']) ?: '<span class="text-muted fst-italic">No description</span>'; ?>
                                        </td>
                                        <td class="text-muted">
                                            <small>
                                                <i class="bi bi-calendar"></i>
                                                <?php echo date('M j, Y', strtotime($category['created_at'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                <a href="categories.php?edit_id=<?php echo $category['id']; ?>"
                                                   class="btn btn-success">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="categories.php?del_id=<?php echo $category['id']; ?>"
                                                   class="btn btn-danger"
                                                   onclick="return confirm('Are you sure you want to delete this category?')">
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

        <!-- Edit Category Form -->
        <?php
        if (isset($_GET['edit_id'])) {
            $edit_id =  $_GET['edit_id'];
            $s = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
            $s->execute([$edit_id]);
            $cat = $s->fetch();
            if ($cat):
                ?>
                <div class="card edit-card shadow-sm">
                    <div class="card-header card-header-gradient card-header-edit">
                        <h5 class="card-title mb-0 fw-bold text-dark">
                            <i class="bi bi-pencil-square text-danger"></i> Edit Category
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" class="row g-3">
                            <div class="col-md-5">
                                <label class="form-label">
                                    <i class="bi bi-tag text-danger"></i> Category Name *
                                </label>
                                <input type="text"
                                       class="form-control"
                                       name="name"
                                       value="<?php echo ($cat['name']); ?>"
                                       required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label">
                                    <i class="bi bi-text-paragraph text-danger"></i> Description
                                </label>
                                <input type="text"
                                       class="form-control"
                                       name="description"
                                       value="<?php echo   ($cat['description']); ?>">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100" name="update_category">
                                    <i class="bi bi-check-circle"></i> Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php
            endif;
        }
        ?>

    </div>
</main>

<?php include 'includes/footer.php'; ?>