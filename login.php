<?php


// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: /dashboard");
   exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login (AJAX)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card shadow-lg">
                    <div class="card-header text-center bg-primary text-white">
                        <h4>Login</h4>
                    </div>
                    <div class="card-body">
                        <div id="alertBox"></div>

                        <form id="loginForm">
                            <div class="mb-3">
                                <label class="form-label">Email or Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Login</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
document.getElementById("loginForm").addEventListener("submit", async function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    try {
        let response = await fetch("admin/ajax/login_api.php", {
            method: "POST",
            body: formData
        });

        let result = await response.json();

        if (result.success) {
            window.location.href = result.redirect; // redirect to dashboard
        } else {
            document.getElementById("alertBox").innerHTML =
                `<div class="alert alert-danger">${result.message}</div>`;
        }
    } catch (error) {
        document.getElementById("alertBox").innerHTML =
            `<div class="alert alert-danger">Error connecting to server</div>`;
    }
});
</script>
</body>
</html>
