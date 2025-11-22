<?php
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user === 'admin' && $pass === 'admin123') {
        $_SESSION['admin'] = true;
        header('Location: ../admin/index.php');
        exit;
    } else {
        $error = 'Invalid login information';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/main.css" rel="stylesheet">
</head>

<body class="bg-light">
    <nav class="navbar navbar-dark navbar-gradient shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="index.php">✨ My Blog</a>
            <a class="btn btn-outline-light ms-auto" href="../index.php">Go to HomePage</a </div>
    </nav>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title text-center mb-4">Admin Login</h3>
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($error); ?></div>
                        <?php endif; ?>
                        <form method="POST" autocomplete="off">
                            <div class="mb-3">
                                <input type="text" class="form-control form-control-lg" name="username"
                                    placeholder="Username" required>
                            </div>
                            <div class="mb-3">
                                <input type="password" class="form-control form-control-lg" name="password"
                                    placeholder="Password" required>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
                <p class="text-center text-muted mt-3">&copy; <?= date('Y'); ?> Blog System </p>
            </div>
        </div>
    </div>
    <?php include("../inc/Footer.php")?>
    <script src="../js/bootstrap.bundle.min.js"></script>
</body>

</html>