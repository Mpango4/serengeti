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

<div class="content-wrapper">
    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Edit User</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                        <li class="breadcrumb-item"><a href="/user/list">Users</a></li>
                        <li class="breadcrumb-item active">Edit User</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title">Edit <?= htmlspecialchars($user['name']); ?></h3>
                </div>
                <form id="editUserForm" enctype="multipart/form-data">
                    <div class="card-body">
                        <input type="hidden" name="id" value="<?= $user['id']; ?>">
                        <input type="hidden" name="current_avatar" value="<?= $user['avatar']; ?>">

                        <div class="text-center mb-3">
                            <img src="<?= !empty($user['avatar']) ? "/admin/ajax/uploads/avatars/".$user['avatar'] : "uploads/avatars/default.png" ?>" 
                                 alt="Avatar" class="img-circle elevation-2" style="width:100px; height:100px;">
                        </div>

                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($user['name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="username">Username</label>
                            <input type="text" class="form-control" name="username" value="<?= htmlspecialchars($user['username']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($user['email']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password <small>(leave blank to keep current)</small></label>
                            <input type="password" class="form-control" name="password">
                        </div>

                        <div class="form-group">
                            <label for="role">Role</label>
                            <select name="role" class="form-control">
                                <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
                                <option value="receptionist" <?= $user['role']=='receptionist'?'selected':'' ?>>Receptionist</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" class="form-control">
                                <option value="active" <?= $user['status']=='active'?'selected':'' ?>>Active</option>
                                <option value="inactive" <?= $user['status']=='inactive'?'selected':'' ?>>Inactive</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="avatar">Change Avatar</label>
                            <input type="file" name="avatar" class="form-control">
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Save Changes</button>
                        <a href="/user/list" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script>
$(document).ready(function() {
    $("#editUserForm").on("submit", function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        $.ajax({
            url: "/admin/ajax/user_api.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function(res) {
                if(res.success) {
                    alert(res.message);
                    window.location.href = "/user/list";
                } else {
                    alert(res.message);
                }
            },
            error: function() {
                alert("An error occurred");
            }
        });
    });
});
</script>
