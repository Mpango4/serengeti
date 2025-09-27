<?php
include("includes/nav.php");
include("includes/sidebar.php");
require_once 'admin/ajax/config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<h3>User ID not provided</h3>";
    exit;
}

// Fetch user
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo "<h3>User not found</h3>";
    exit;
}
?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-user"></i> User Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                        <li class="breadcrumb-item"><a href="/user/list">Users</a></li>
                        <li class="breadcrumb-item active">View User</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Profile Card -->
                <div class="col-md-4">
                    <div class="card card-primary card-outline">
                        <div class="card-body box-profile text-center">
                            <div class="mb-3">
                                <img class="profile-user-img img-fluid img-circle"
                                    src="<?= !empty($user['avatar']) ? "/admin/ajax/uploads/avatars/".$user['avatar'] : "uploads/avatars/default.png" ?>"
                                    alt="User profile picture"
                                    style="width:100px; height:100px;">
                            </div>
                            <h3 class="profile-username text-center"><?= htmlspecialchars($user['name']); ?></h3>
                            <p class="text-muted text-center"><?= ucfirst(htmlspecialchars($user['role'])); ?></p>
                        </div>
                    </div>
                </div>

                <!-- User Info -->
                <div class="col-md-8">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fas fa-id-card"></i> User Information</h3>
                        </div>
                        <div class="card-body">
                            <strong><i class="fas fa-user mr-1"></i> Username</strong>
                            <p class="text-muted"><?= htmlspecialchars($user['username']); ?></p>
                            <hr>

                            <strong><i class="fas fa-envelope mr-1"></i> Email</strong>
                            <p class="text-muted"><?= htmlspecialchars($user['email']); ?></p>
                            <hr>

                            <strong><i class="fas fa-user-tag mr-1"></i> Role</strong>
                            <p class="text-muted">
                                <span class="badge badge-info"><?= htmlspecialchars($user['role']); ?></span>
                            </p>
                            <hr>

                            <strong><i class="fas fa-toggle-on mr-1"></i> Status</strong>
                            <p class="text-muted">
                                <?php if ($user['status'] === 'active'): ?>
                                    <span class="badge badge-success">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">Inactive</span>
                                <?php endif; ?>
                            </p>
                            <hr>

                            <strong><i class="fas fa-calendar-alt mr-1"></i> Registered</strong>
                            <p class="text-muted"><?= date("Y-m-d H:i", strtotime($user['created_at'])); ?></p>
                        </div>
                        <div class="card-footer text-right">
                            <a href="/user/edit?id=<?= $user['id']; ?>" class="btn btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="/user/list" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
