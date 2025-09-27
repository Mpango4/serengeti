<?php include("includes/nav.php"); ?>
<?php include("includes/sidebar.php"); ?>

<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Page Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">User Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard">Home</a></li>
                        <li class="breadcrumb-item active">Users</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">All Users</h3>
                    <div class="card-tools">
                        <a href="/user/add" class="btn btn-success btn-sm ml-2">
                            <i class="fas fa-user-plus"></i> Add New User
                        </a>
                    </div>
                </div>

                <div class="card-body table-responsive">
                    <table id="userTable" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Profile</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Registered</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- AJAX loaded by DataTables -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Footer -->
<footer class="main-footer">
    <strong>&copy; 2023 <a href="#">Luxury Haven Hotel</a>.</strong> All rights reserved.
</footer>

<aside class="control-sidebar control-sidebar-dark"></aside>

</div> <!-- ./wrapper -->

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#userTable').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "/admin/ajax/user_api.php",
            "type": "GET"
        },
        "columns": [
            { "data": "id" },
            { 
                "data": "avatar",
                "render": function(data, type, row) {
                    return `<div class="d-flex align-items-center">
                                <img src="${data}" alt="User" class="mr-2" style="width:40px;height:40px;border-radius:50%;">
                                <div>
                                    <div>${row.name}</div>
                                    <small class="text-muted">${row.username}</small>
                                </div>
                            </div>`;
                }
            },
            { "data": "email" },
            { "data": "role" },
            { 
                "data": "status",
                "render": function(data) {
                    let badge = data === 'active' ? 'badge-success' : 'badge-secondary';
                    return `<span class="badge ${badge}">${data}</span>`;
                }
            },
            { "data": "created_at" },
            { 
                "data": "id",
                "orderable": false,
                "searchable": false,
                "render": function(data) {
                    return `
                        <button class="btn btn-sm btn-info viewUser" data-id="${data}" title="View"><i class="fas fa-eye"></i></button>
                        <button class="btn btn-sm btn-warning editUser" data-id="${data}" title="Edit"><i class="fas fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger deleteUser" data-id="${data}" title="Delete"><i class="fas fa-trash"></i></button>
                    `;
                }
            }
        ]
    });

    // Handle Delete
    $('#userTable').on('click', '.deleteUser', function() {
        let userId = $(this).data('id');
        if(confirm('Are you sure you want to delete this user?')) {
            $.ajax({
                url: '/admin/ajax/user_api.php',
                method: 'POST',
                data: { delete: 1, id: userId },
                success: function(res) {
                    table.ajax.reload();
                    alert('User deleted successfully');
                }
            });
        }
    });

   // Handle Edit
$('#userTable').on('click', '.editUser', function() {
    let id = $(this).data('id');
    // Route via index.php
    window.location.href = "/user/edit?id=" + id;
});

// Handle View
$('#userTable').on('click', '.viewUser', function() {
    let id = $(this).data('id');
    // Route via index.php
    window.location.href = "/user/view?id=" + id;
});

    });

</script>
