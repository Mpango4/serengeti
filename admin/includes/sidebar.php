<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="/home" class="brand-link">
        <span class="brand-text font-weight-light ml-3">Luxury Haven Admin</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="gerad.jpg" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">Admin User</a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-item">
                    <a href="/dashboard" class="nav-link">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/user/list" class="nav-link">
                        <i class="nav-icon fas fa-bed"></i>
                        <p>user Management</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/rooms/list" class="nav-link">
                        <i class="nav-icon fas fa-bed"></i>
                        <p>Room Management</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/bookings/list" class="nav-link">
                        <i class="nav-icon fas fa-calendar-check"></i>
                        <p>Bookings</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/guests/list" class="nav-link">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Guests</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/amenities/list" class="nav-link active">
                        <i class="nav-icon fas fa-concierge-bell"></i>
                        <p>Amenities</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/gallery/list" class="nav-link">
                        <i class="nav-icon fas fa-image"></i>
                        <p>Gallery</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/testimonials/list" class="nav-link">
                        <i class="nav-icon fas fa-star"></i>
                        <p>Testimonials</p>
                    </a>
                </li>

               

                <li class="nav-item">
                    <a href="/settings" class="nav-link">
                        <i class="nav-icon fas fa-cog"></i>
                        <p>Settings</p>
                    </a>
                </li>
                <!-- <li class="nav-item">
                    <a href="/content/list" class="nav-link">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Pages Content</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/help" class="nav-link">
                        <i class="nav-icon fas fa-question-circle"></i>
                        <p>Help & Support</p>
                    </a>
                </li> -->

            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        let currentUrl = window.location.pathname;

        document.querySelectorAll('.nav-link').forEach(link => {
            if (currentUrl.startsWith(link.getAttribute('href'))) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    });
</script>
