<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - PHP Blog</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/main.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/admin.css">
    <link rel="stylesheet" href="../css/bootstrap-icons.css">

</head>

<body class="bg-light min-vh-100 d-flex flex-column ">
    <nav class="navbar navbar-dark admin-navbar navbar-gradient">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="bi bi-speedometer2"></i> Admin Dashboard
            </a>
            <div class="d-flex align-items-center gap-3">
                <div class="admin-user-badge text-white">
                    <i class="bi bi-person-circle fs-5"></i>
                    <span class="ms-2 fw-semibold">Admin</span>
                </div>
                <a href="../auth/logout.php" class="btn btn-outline-light btn-logout">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </nav>
    <div class="container-fluid flex-grow-1">
        <div class="row h-100">