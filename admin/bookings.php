<?php include("includes/db.php"); ?>
<?php include("includes/nav.php"); ?>
<?php include("includes/sidebar.php"); ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Bookings Management</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.html">Home</a></li>
                            <li class="breadcrumb-item active">Bookings</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <!-- Stats boxes -->
                <div class="row">
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3 id="statsTotal">0</h3>
                                <p>Total Bookings</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3 id="statsConfirmed">0</h3>
                                <p>Confirmed</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h3 id="statsPending">0</h3>
                                <p>Pending Confirmations</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-danger">
                            <div class="inner">
                                <h3 id="statsCancelled">0</h3>
                                <p>Cancellations</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div>
                <!-- /.row -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">All Bookings</h3>
                                <div class="card-tools">
                                    <div class="input-group input-group-sm">
                                        <input type="text" class="form-control" id="searchFilter" placeholder="Search bookings">
                                        <div class="input-group-append">
                                            <button class="btn btn-primary" id="searchButton">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <!-- Filters -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="card filter-card">
                                            <div class="card-header" data-toggle="collapse" data-target="#filterCollapse">
                                                <h3 class="card-title">
                                                    <i class="fas fa-filter"></i> Filters
                                                    <i class="fas fa-chevron-down float-right"></i>
                                                </h3>
                                            </div>
                                            <div class="card-body collapse" id="filterCollapse">
                                                <div class="row">
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Status</label>
                                                            <select class="form-control" id="statusFilter">
                                                                <option value="">All Statuses</option>
                                                                <option value="confirmed">Confirmed</option>
                                                                <option value="pending">Pending</option>
                                                                <option value="cancelled">Cancelled</option>
                                                                <option value="checked-in">Checked In</option>
                                                                <option value="checked-out">Checked Out</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Date Range</label>
                                                            <div class="input-group">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">
                                                                        <i class="far fa-calendar-alt"></i>
                                                                    </span>
                                                                </div>
                                                                <input type="text" class="form-control float-right" id="dateRangeFilter">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Room Type</label>
                                                            <select class="form-control" id="roomTypeFilter">
                                                                <option value="">All Room Types</option>
                                                                <option value="deluxe">Deluxe Room</option>
                                                                <option value="executive">Executive Suite</option>
                                                                <option value="presidential">Presidential Suite</option>
                                                                <option value="family">Family Room</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Sort By</label>
                                                            <select class="form-control" id="sortFilter">
                                                                <option value="newest">Newest First</option>
                                                                <option value="oldest">Oldest First</option>
                                                                <option value="checkin">Check-in Date</option>
                                                                <option value="total">Total Amount</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12 text-right">
                                                        <button class="btn btn-default" id="resetFilters">Reset</button>
                                                        <button class="btn btn-primary" id="applyFilters">Apply Filters</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Bookings Table -->
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover" id="bookingsTable">
                                        <thead>
                                            <tr>
                                                <th>Booking ID</th>
                                                <th>Guest</th>
                                                <th>Room</th>
                                                <th>Check-in</th>
                                                <th>Check-out</th>
                                                <th>Nights</th>
                                                <th>Total</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Dynamic rows via AJAX -->
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="dataTables_info" id="paginationInfo">Showing 0 to 0 of 0 entries</div>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="pagination pagination-sm float-right" id="bookingsPagination">
                                            <!-- Pagination will be loaded dynamically -->
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <footer class="main-footer">
        <strong>Copyright &copy; 2023 <a href="#">Luxury Haven Hotel</a>.</strong>
        All rights reserved.
        <div class="float-right d-none d-sm-inline-block">
            <b>Version</b> 1.0.0
        </div>
    </footer>

    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<!-- jQuery -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- Date Range Picker -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.css" />

<style>
    .guest-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }
    
    .booking-status-badge {
        padding: 4px 8px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
    }
    
    .status-pending {
        background-color: #ffc107;
        color: #000;
    }
    
    .status-confirmed {
        background-color: #28a745;
        color: #fff;
    }
    
    .status-checked-in {
        background-color: #17a2b8;
        color: #fff;
    }
    
    .status-checked-out {
        background-color: #6c757d;
        color: #fff;
    }
    
    .status-cancelled {
        background-color: #dc3545;
        color: #fff;
    }
    
    .filter-card .card-header {
        cursor: pointer;
        background-color: #f8f9fa;
    }
    
    .booking-action-btn {
        margin: 0 2px;
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
</style>

<script>
$(document).ready(function() {
    // Initialize date range picker
    $('#dateRangeFilter').daterangepicker({
        opens: 'left',
        locale: {
            format: 'YYYY-MM-DD'
        }
    });

    // Initialize toastr
    toastr.options = {
        closeButton: true,
        progressBar: true,
        positionClass: "toast-top-right",
        timeOut: 3000
    };

    // Fetch bookings dynamically
    function loadBookings(filters = {}) {
        $.ajax({
            url: '/admin/ajax/bookings_api.php',
            method: 'GET',
            data: { action: 'get_bookings', ...filters },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    const tbody = $('#bookingsTable tbody');
                    tbody.empty();

                    response.data.forEach(booking => {
                        const statusClass = booking.status.replace('_', '-');
                        const row = `
                            <tr>
                                <td>#${booking.booking_code}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="${booking.guest_avatar || 'https://via.placeholder.com/40'}" alt="Guest" class="guest-avatar mr-2">
                                        <div>
                                            <div>${booking.guest_name}</div>
                                            <small class="text-muted">${booking.guest_email}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div>${booking.room_number || 'N/A'}</div>
                                    <small class="text-muted">${booking.room_type || 'Not assigned'}</small>
                                </td>
                                <td>${booking.checkin_date_formatted}</td>
                                <td>${booking.checkout_date_formatted}</td>
                                <td>${booking.nights}</td>
                                <td>$${booking.total_amount_formatted}</td>
                                <td><span class="booking-status-badge status-${statusClass}">${booking.status.replace('-', ' ').toUpperCase()}</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info booking-action-btn" data-id="${booking.id}" data-action="view" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    ${booking.status === 'pending' ? `
                                        <button class="btn btn-sm btn-success booking-action-btn" data-id="${booking.id}" data-action="confirm" title="Confirm Booking">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger booking-action-btn" data-id="${booking.id}" data-action="cancel" title="Cancel Booking">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    ` : ''}
                                    ${booking.status === 'confirmed' ? `
                                        <button class="btn btn-sm btn-primary booking-action-btn" data-id="${booking.id}" data-action="checkin" title="Check In">
                                            <i class="fas fa-key"></i>
                                        </button>
                                    ` : ''}
                                    ${booking.status === 'checked-in' ? `
                                        <button class="btn btn-sm btn-warning booking-action-btn" data-id="${booking.id}" data-action="checkout" title="Check Out">
                                            <i class="fas fa-sign-out-alt"></i>
                                        </button>
                                    ` : ''}
                                    <button class="btn btn-sm btn-secondary booking-action-btn" data-id="${booking.id}" data-action="message" title="Send Message">
                                        <i class="fas fa-envelope"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                        tbody.append(row);
                    });

                    // Update pagination info
                    const pagination = response.pagination;
                    const startItem = ((pagination.current_page - 1) * pagination.per_page) + 1;
                    const endItem = Math.min(startItem + pagination.per_page - 1, pagination.total);
                    $('#paginationInfo').text(`Showing ${startItem} to ${endItem} of ${pagination.total} entries`);

                    // Update pagination controls
                    updatePagination(pagination);

                } else {
                    toastr.error('Failed to load bookings: ' + response.error);
                }
            },
            error: function(err) {
                console.error('Error fetching bookings:', err);
                toastr.error('Error fetching bookings');
            }
        });
    }

    function updatePagination(pagination) {
        const paginationContainer = $('#bookingsPagination');
        paginationContainer.empty();

        if (pagination.total_pages <= 1) return;

        // Previous button
        paginationContainer.append(`
            <li class="page-item ${pagination.current_page === 1 ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${pagination.current_page - 1}">«</a>
            </li>
        `);

        // Page numbers
        const startPage = Math.max(1, pagination.current_page - 2);
        const endPage = Math.min(pagination.total_pages, startPage + 4);
        
        for (let i = startPage; i <= endPage; i++) {
            paginationContainer.append(`
                <li class="page-item ${i === pagination.current_page ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `);
        }

        // Next button
        paginationContainer.append(`
            <li class="page-item ${pagination.current_page === pagination.total_pages ? 'disabled' : ''}">
                <a class="page-link" href="#" data-page="${pagination.current_page + 1}">»</a>
            </li>
        `);
    }

    // Load booking stats
    function loadBookingStats() {
        $.ajax({
            url: '/admin/ajax/bookings_api.php',
            method: 'GET',
            data: { action: 'get_stats' },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    $('#statsTotal').text(response.data.total);
                    $('#statsPending').text(response.data.pending);
                    $('#statsConfirmed').text(response.data.confirmed);
                    $('#statsCheckedIn').text(response.data.checked_in);
                    $('#statsCancelled').text(response.data.cancelled);
                } else {
                    console.error('Failed to load stats:', response.error);
                }
            },
            error: function(err) {
                console.error('Error fetching stats:', err);
            }
        });
    }

    // Initial load
    loadBookings();
    loadBookingStats();

    // Filter button
    $('#applyFilters').click(function() {
        const status = $('#statusFilter').val();
        const roomType = $('#roomTypeFilter').val();
        const sortBy = $('#sortFilter').val();
        const dateRange = $('#dateRangeFilter').val();
        const search = $('#searchFilter').val();

        let filters = { 
            status, 
            room_type: roomType, 
            sort: sortBy,
            search: search
        };

        if (dateRange) {
            const dates = dateRange.split(' - ');
            if (dates.length === 2) {
                filters.start_date = dates[0];
                filters.end_date = dates[1];
            }
        }

        loadBookings(filters);
        $('#filterCollapse').collapse('hide');
    });

    // Search button
    $('#searchButton').click(function() {
        $('#applyFilters').click();
    });

    // Enter key in search field
    $('#searchFilter').keypress(function(e) {
        if (e.which == 13) {
            $('#applyFilters').click();
        }
    });

    $('#resetFilters').click(function() {
        $('#statusFilter').val('');
        $('#roomTypeFilter').val('');
        $('#sortFilter').val('newest');
        $('#dateRangeFilter').val('');
        $('#searchFilter').val('');
        loadBookings();
    });

    // Pagination click handler
    $(document).on('click', '.page-link', function(e) {
        e.preventDefault();
        const page = $(this).data('page');
        if (page) {
            const currentFilters = {
                status: $('#statusFilter').val(),
                room_type: $('#roomTypeFilter').val(),
                sort: $('#sortFilter').val(),
                search: $('#searchFilter').val()
            };
            
            const dateRange = $('#dateRangeFilter').val();
            if (dateRange) {
                const dates = dateRange.split(' - ');
                if (dates.length === 2) {
                    currentFilters.start_date = dates[0];
                    currentFilters.end_date = dates[1];
                }
            }
            
            loadBookings({ ...currentFilters, page });
        }
    });

    // Booking action buttons
    $(document).on('click', '.booking-action-btn', function() {
        const id = $(this).data('id');
        const action = $(this).data('action');
        
        switch(action) {
            case 'view':
                viewBookingDetails(id);
                break;
            case 'confirm':
                updateBookingStatus(id, 'confirmed');
                break;
            case 'cancel':
                updateBookingStatus(id, 'cancelled');
                break;
            case 'checkin':
                updateBookingStatus(id, 'checked-in');
                break;
            case 'checkout':
                updateBookingStatus(id, 'checked-out');
                break;
            case 'message':
                sendMessageToGuest(id);
                break;
        }
    });

    function viewBookingDetails(id) {
        $.ajax({
            url: '/admin/ajax/bookings_api.php',
            method: 'GET',
            data: { action: 'get_booking', id: id },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    // Show booking details in a modal
                    const booking = response.data;
                    const modalContent = `
                        <div class="modal fade" id="bookingDetailsModal" tabindex="-1" role="dialog">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Booking Details - #${booking.booking_code}</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6>Guest Information</h6>
                                                <p><strong>Name:</strong> ${booking.guest_name}</p>
                                                <p><strong>Email:</strong> ${booking.guest_email}</p>
                                                <p><strong>Phone:</strong> ${booking.guest_phone}</p>
                                                ${booking.guest_address ? `<p><strong>Address:</strong> ${booking.guest_address}</p>` : ''}
                                                ${booking.guest_city ? `<p><strong>City:</strong> ${booking.guest_city}</p>` : ''}
                                                ${booking.guest_country ? `<p><strong>Country:</strong> ${booking.guest_country}</p>` : ''}
                                            </div>
                                            <div class="col-md-6">
                                                <h6>Booking Details</h6>
                                                <p><strong>Room:</strong> ${booking.room_number} (${booking.room_type})</p>
                                                <p><strong>Check-in:</strong> ${booking.checkin_date_formatted}</p>
                                                <p><strong>Check-out:</strong> ${booking.checkout_date_formatted}</p>
                                                <p><strong>Nights:</strong> ${booking.nights}</p>
                                                <p><strong>Total:</strong> $${booking.total_amount_formatted}</p>
                                                <p><strong>Guests:</strong> ${booking.adults || 0} Adults, ${booking.children || 0} Children</p>
                                                <p><strong>Status:</strong> <span class="booking-status-badge status-${booking.status.replace('_', '-')}">${booking.status.replace('-', ' ').toUpperCase()}</span></p>
                                            </div>
                                        </div>
                                        ${booking.special_requests ? `
                                        <div class="row mt-3">
                                            <div class="col-12">
                                                <h6>Special Requests</h6>
                                                <p>${booking.special_requests}</p>
                                            </div>
                                        </div>
                                        ` : ''}
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                    
                    // Remove existing modal if any
                    $('#bookingDetailsModal').remove();
                    $('body').append(modalContent);
                    $('#bookingDetailsModal').modal('show');
                } else {
                    toastr.error('Failed to load booking details: ' + response.error);
                }
            }
        });
    }

    function updateBookingStatus(id, status) {
        if (!confirm(`Are you sure you want to mark this booking as ${status.toUpperCase()}?`)) {
            return;
        }

        $.ajax({
            url: '/admin/ajax/bookings_api.php',
            method: 'POST',
            data: { 
                action: 'update_status',
                id: id,
                status: status
            },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    toastr.success(`Booking status updated to ${status.toUpperCase()}`);
                    loadBookings();
                    loadBookingStats();
                } else {
                    toastr.error('Failed to update status: ' + response.error);
                }
            }
        });
    }

    function sendMessageToGuest(id) {
        // Implementation for sending messages to guests
        alert(`Send message functionality for booking ID ${id} would be implemented here.`);
    }

    // Toggle filter section
    $('.filter-card .card-header').click(function() {
        $(this).find('.fa-chevron-down').toggleClass('fa-rotate-180');
    });
});
</script>
</body>
</html>