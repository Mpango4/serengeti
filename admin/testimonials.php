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
                        <h1 class="m-0">Testimonials Management</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.html">Home</a></li>
                            <li class="breadcrumb-item active">Testimonials</li>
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
                                <p>Total Testimonials</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3 id="statsApproved">0</h3>
                                <p>Approved Testimonials</p>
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
                                <p>Pending Review</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3 id="statsFeatured">0</h3>
                                <p>Featured Testimonials</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-award"></i>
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
                                <h3 class="card-title">All Testimonials</h3>
                                <div class="card-tools">
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#addTestimonialModal">
                                        <i class="fas fa-plus"></i> Add New Testimonial
                                    </button>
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
                                                                <option value="approved">Approved</option>
                                                                <option value="pending">Pending</option>
                                                                <option value="rejected">Rejected</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Rating</label>
                                                            <select class="form-control" id="ratingFilter">
                                                                <option value="">All Ratings</option>
                                                                <option value="5">5 Stars</option>
                                                                <option value="4">4 Stars</option>
                                                                <option value="3">3 Stars</option>
                                                                <option value="2">2 Stars</option>
                                                                <option value="1">1 Star</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Sort By</label>
                                                            <select class="form-control" id="sortFilter">
                                                                <option value="newest">Newest First</option>
                                                                <option value="oldest">Oldest First</option>
                                                                <option value="rating_high">Highest Rating</option>
                                                                <option value="rating_low">Lowest Rating</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Search</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="searchFilter" placeholder="Search testimonials...">
                                                                <div class="input-group-append">
                                                                    <button class="btn btn-primary" id="searchButton">
                                                                        <i class="fas fa-search"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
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

                                <!-- Status Filter Buttons -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="d-flex flex-wrap" id="statusFilterButtons">
                                            <button class="btn btn-outline-primary status-filter active" data-status="all">
                                                All Testimonials
                                            </button>
                                            <button class="btn btn-outline-primary status-filter" data-status="approved">
                                                Approved
                                            </button>
                                            <button class="btn btn-outline-primary status-filter" data-status="pending">
                                                Pending Review
                                            </button>
                                            <button class="btn btn-outline-primary status-filter" data-status="rejected">
                                                Rejected
                                            </button>
                                            <button class="btn btn-outline-primary status-filter" data-status="featured">
                                                Featured
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Testimonials Grid View -->
                                <div class="row" id="testimonialsGrid">
                                    <!-- Testimonials will be loaded dynamically -->
                                </div>

                                <!-- Testimonials Table View (Hidden by default) -->
                                <div class="table-responsive d-none" id="testimonialsTable">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Guest</th>
                                                <th>Rating</th>
                                                <th>Stay Details</th>
                                                <th>Testimonial Excerpt</th>
                                                <th>Status</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="testimonialsTableBody">
                                            <!-- Table rows will be loaded dynamically -->
                                        </tbody>
                                    </table>
                                </div>

                                <!-- View Toggle -->
                                <div class="row mt-3">
                                    <div class="col-md-12 text-center">
                                        <div class="btn-group btn-group-toggle" data-toggle="buttons">
                                            <label class="btn btn-outline-primary active">
                                                <input type="radio" name="viewOptions" id="gridView" autocomplete="off" checked>
                                                <i class="fas fa-th-large"></i> Grid View
                                            </label>
                                            <label class="btn btn-outline-primary">
                                                <input type="radio" name="viewOptions" id="tableView" autocomplete="off">
                                                <i class="fas fa-table"></i> Table View
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Pagination -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="dataTables-info" id="paginationInfo">Showing 0 to 0 of 0 entries</div>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="pagination pagination-sm float-right" id="testimonialsPagination">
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

<!-- Add Testimonial Modal -->
<div class="modal fade" id="addTestimonialModal" tabindex="-1" role="dialog" aria-labelledby="addTestimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addTestimonialModalLabel">Add New Testimonial</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addTestimonialForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="guestName">Guest Name *</label>
                        <input type="text" class="form-control" id="guestName" name="guest_name" placeholder="Enter guest name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="guestEmail">Guest Email</label>
                        <input type="email" class="form-control" id="guestEmail" name="guest_email" placeholder="Enter guest email">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stayDate">Stay Date</label>
                                <input type="month" class="form-control" id="stayDate" name="stay_date">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="roomType">Room Type</label>
                                <select class="form-control" id="roomType" name="room_type">
                                    <option value="">Select Room Type</option>
                                    <option value="Deluxe Room">Deluxe Room</option>
                                    <option value="Executive Suite">Executive Suite</option>
                                    <option value="Presidential Suite">Presidential Suite</option>
                                    <option value="Family Room">Family Room</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="testimonialRating">Rating *</label>
                        <div>
                            <div class="star-rating" id="testimonialRating">
                                <i class="far fa-star" data-rating="1"></i>
                                <i class="far fa-star" data-rating="2"></i>
                                <i class="far fa-star" data-rating="3"></i>
                                <i class="far fa-star" data-rating="4"></i>
                                <i class="far fa-star" data-rating="5"></i>
                            </div>
                            <input type="hidden" id="ratingValue" name="rating" value="0" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="testimonialText">Testimonial Text *</label>
                        <textarea class="form-control" id="testimonialText" name="testimonial_text" rows="4" placeholder="Enter testimonial text" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="guestAvatar">Guest Avatar</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="guestAvatar" name="avatar" accept="image/*">
                            <label class="custom-file-label" for="guestAvatar">Choose file</label>
                        </div>
                        <small class="form-text text-muted">Max file size: 2MB. Supported formats: JPG, PNG, GIF</small>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="testimonialStatus">Status</label>
                                <select class="form-control" id="testimonialStatus" name="status">
                                    <option value="approved">Approved</option>
                                    <option value="pending">Pending</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="testimonialDate">Testimonial Date</label>
                                <input type="date" class="form-control" id="testimonialDate" name="testimonial_date">
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="featuredTestimonial" name="is_featured" value="1">
                        <label class="form-check-label" for="featuredTestimonial">Feature this testimonial</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveTestimonial">Save Testimonial</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Testimonial Modal -->
<div class="modal fade" id="editTestimonialModal" tabindex="-1" role="dialog" aria-labelledby="editTestimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editTestimonialModalLabel">Edit Testimonial</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editTestimonialForm">
                    <input type="hidden" id="editTestimonialId" name="id">
                    <div class="form-group">
                        <label for="editGuestName">Guest Name *</label>
                        <input type="text" class="form-control" id="editGuestName" name="guest_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="editGuestEmail">Guest Email</label>
                        <input type="email" class="form-control" id="editGuestEmail" name="guest_email">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editStayDate">Stay Date</label>
                                <input type="month" class="form-control" id="editStayDate" name="stay_date">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="editRoomType">Room Type</label>
                                <select class="form-control" id="editRoomType" name="room_type">
                                    <option value="">Select Room Type</option>
                                    <option value="Deluxe Room">Deluxe Room</option>
                                    <option value="Executive Suite">Executive Suite</option>
                                    <option value="Presidential Suite">Presidential Suite</option>
                                    <option value="Family Room">Family Room</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="editTestimonialRating">Rating *</label>
                        <div>
                            <div class="star-rating" id="editTestimonialRating">
                                <i class="far fa-star" data-rating="1"></i>
                                <i class="far fa-star" data-rating="2"></i>
                                <i class="far fa-star" data-rating="3"></i>
                                <i class="far fa-star" data-rating="4"></i>
                                <i class="far fa-star" data-rating="5"></i>
                            </div>
                            <input type="hidden" id="editRatingValue" name="rating" value="0" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="editTestimonialText">Testimonial Text *</label>
                        <textarea class="form-control" id="editTestimonialText" name="testimonial_text" rows="4" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="editTestimonialStatus">Status</label>
                        <select class="form-control" id="editTestimonialStatus" name="status">
                            <option value="approved">Approved</option>
                            <option value="pending">Pending</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="editFeaturedTestimonial" name="is_featured" value="1">
                        <label class="form-check-label" for="editFeaturedTestimonial">Feature this testimonial</label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="updateTestimonial">Update Testimonial</button>
            </div>
        </div>
    </div>
</div>

<!-- View Testimonial Modal -->
<div class="modal fade" id="viewTestimonialModal" tabindex="-1" role="dialog" aria-labelledby="viewTestimonialModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewTestimonialModalLabel">Testimonial Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-4 text-center">
                        <img id="viewAvatar" src="" alt="Guest Avatar" class="img-fluid rounded-circle mb-3" style="max-width: 150px;">
                        <div id="viewStarRating" class="star-rating mb-3"></div>
                        <div id="viewStatusBadge" class="badge mb-3"></div>
                        <div id="viewFeaturedBadge" class="badge badge-warning d-none">Featured</div>
                    </div>
                    <div class="col-md-8">
                        <h4 id="viewGuestName"></h4>
                        <p class="text-muted" id="viewStayDetails"></p>
                        <p class="text-muted" id="viewEmail"></p>
                        
                        <div class="testimonial-content mt-4">
                            <h5>Testimonial</h5>
                            <p id="viewTestimonialText" class="font-italic"></p>
                        </div>
                        
                        <div class="testimonial-meta mt-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Submitted:</strong> <span id="viewCreatedAt"></span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Last Updated:</strong> <span id="viewUpdatedAt"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- jQuery -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<style>
    .testimonial-card {
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
    }
    
    .testimonial-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .testimonial-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 15px;
    }
    
    .star-rating {
        color: #ffc107;
        margin-bottom: 10px;
    }
    
    .testimonial-text {
        height: 80px;
        overflow: hidden;
        margin-bottom: 15px;
    }
    
    .rating-badge {
        background: #f8f9fa;
        color: #6c757d;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        margin-right: 5px;
    }
    
    .testimonial-status-badge {
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        color: white;
    }
    
    .status-approved {
        background: #28a745;
    }
    
    .status-pending {
        background: #ffc107;
    }
    
    .status-rejected {
        background: #dc3545;
    }
    
    .featured-badge {
        background: #007bff;
        color: white;
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        margin-left: 5px;
    }
    
    .filter-card .card-header {
        cursor: pointer;
    }
    
    .testimonial-action-btn {
        margin: 0 2px;
    }
    
    .pagination {
        margin: 0;
    }
</style>

<script>
    // Testimonials management class
    class TestimonialsManager {
        constructor() {
            this.currentPage = 1;
            this.itemsPerPage = 6;
            this.currentStatus = 'all';
            this.currentSort = 'newest';
            this.currentFilters = {};
            
            this.initializeEventListeners();
            this.loadTestimonialStats();
            this.loadTestimonials();
        }

        initializeEventListeners() {
            // Status filter buttons
            $(document).on('click', '.status-filter', (e) => this.filterByStatus(e));
            
            // Apply filters
            $('#applyFilters').on('click', () => this.applyFilters());
            
            // Search button
            $('#searchButton').on('click', () => this.applyFilters());
            
            // Reset filters
            $('#resetFilters').on('click', () => this.resetFilters());
            
            // View toggle
            $('input[name="viewOptions"]').on('change', (e) => this.toggleView(e));
            
            // Pagination
            $(document).on('click', '.page-link', (e) => this.handlePagination(e));
            
            // Testimonial actions
            $(document).on('click', '.testimonial-action-btn', (e) => this.handleTestimonialAction(e));
            
            // Save new testimonial
            $('#saveTestimonial').on('click', () => this.saveTestimonial());
            
            // Update testimonial
            $('#updateTestimonial').on('click', () => this.updateTestimonial());
            
            // Star rating
            $('#testimonialRating i').on('click', (e) => this.setRating(e, 'add'));
            $('#editTestimonialRating i').on('click', (e) => this.setRating(e, 'edit'));
            
            // Set today's date as default for testimonial date
            const today = new Date().toISOString().split('T')[0];
            $('#testimonialDate').val(today);
            
            // Update custom file input label
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName);
            });
            
            // Initialize toastr
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-right",
                timeOut: 3000
            };
        }

        async loadTestimonialStats() {
            try {
                const response = await fetch('/admin/ajax/testimonials_api.php?action=get_stats');
                const data = await response.json();
                
                if (data.success) {
                    this.updateStats(data.data);
                } else {
                    toastr.error('Failed to load statistics');
                }
            } catch (error) {
                console.error('Error loading stats:', error);
                toastr.error('Failed to load statistics');
            }
        }

        updateStats(stats) {
            $('#statsTotal').text(stats.total);
            $('#statsApproved').text(stats.approved);
            $('#statsPending').text(stats.pending);
            $('#statsFeatured').text(stats.featured);
        }

        async loadTestimonials() {
            try {
                let url = `/admin/ajax/testimonials_api.php?action=get_testimonials&page=${this.currentPage}&limit=${this.itemsPerPage}&sort=${this.currentSort}`;
                
                // Add status filter if not 'all'
                if (this.currentStatus !== 'all') {
                    if (this.currentStatus === 'featured') {
                        url += `&featured=1`;
                    } else {
                        url += `&status=${this.currentStatus}`;
                    }
                }
                
                // Add other filters
                Object.keys(this.currentFilters).forEach(key => {
                    if (this.currentFilters[key]) {
                        url += `&${key}=${encodeURIComponent(this.currentFilters[key])}`;
                    }
                });
                
                const response = await fetch(url);
                const data = await response.json();
                
                if (data.success) {
                    this.renderTestimonials(data.data);
                    this.updatePagination(data.pagination);
                } else {
                    toastr.error('Failed to load testimonials');
                }
            } catch (error) {
                console.error('Error loading testimonials:', error);
                toastr.error('Failed to load testimonials');
            }
        }

        renderTestimonials(testimonials) {
            const gridContainer = $('#testimonialsGrid');
            const tableBody = $('#testimonialsTableBody');
            
            gridContainer.empty();
            tableBody.empty();

            if (testimonials.length === 0) {
                gridContainer.html('<div class="col-12 text-center py-5"><i class="fas fa-comment-slash fa-3x mb-3 text-muted"></i><p>No testimonials found</p></div>');
                tableBody.html('<tr><td colspan="7" class="text-center py-4">No testimonials found</td></tr>');
                return;
            }

            testimonials.forEach(testimonial => {
                gridContainer.append(this.createTestimonialCard(testimonial));
                tableBody.append(this.createTestimonialTableRow(testimonial));
            });
        }

        createTestimonialCard(testimonial) {
            const stars = this.generateStarRating(testimonial.rating);
            const statusClass = `status-${testimonial.status}`;
           const avatarUrl = testimonial.guest_avatar 
    ? `/admin/ajax/${testimonial.guest_avatar}` 
    : `https://randomuser.me/api/portraits/${testimonial.guest_gender || (Math.random() > 0.5 ? 'men' : 'women')}/${Math.floor(Math.random() * 99) + 1}.jpg`;
            
            return `
                <div class="col-md-4 col-sm-6 mb-4 testimonial-item" data-id="${testimonial.id}" data-status="${testimonial.status}" data-rating="${testimonial.rating}" data-featured="${testimonial.is_featured}">
                    <div class="card testimonial-card h-100">
                        <div class="card-body text-center">
                            <img src="${avatarUrl}" alt="${testimonial.guest_name}" class="testimonial-avatar">
                            <div class="star-rating">
                                ${stars}
                            </div>
                            <h5 class="card-title">${testimonial.guest_name}</h5>
                            <p class="text-muted">${testimonial.room_type ? testimonial.room_type + ', ' : ''}${testimonial.stay_date ? new Date(testimonial.stay_date).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) : 'N/A'}</p>
                            <div class="testimonial-text">
                                <p>${this.truncateText(testimonial.testimonial_text, 120)}</p>
                            </div>
                            <div class="mb-2">
                                <span class="rating-badge">${testimonial.rating.toFixed(1)} Rating</span>
                                <span class="testimonial-status-badge ${statusClass}">${testimonial.status}</span>
                                ${testimonial.is_featured ? '<span class="featured-badge">Featured</span>' : ''}
                            </div>
                            <div class="btn-group">
                                <button class="btn btn-sm btn-info testimonial-action-btn" data-action="view" data-id="${testimonial.id}" data-toggle="tooltip" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-primary testimonial-action-btn" data-action="edit" data-id="${testimonial.id}" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                ${testimonial.status !== 'approved' ? `
                                    <button class="btn btn-sm btn-success testimonial-action-btn" data-action="approve" data-id="${testimonial.id}" data-toggle="tooltip" title="Approve">
                                        <i class="fas fa-check"></i>
                                    </button>
                                ` : `
                                    <button class="btn btn-sm btn-warning testimonial-action-btn" data-action="unfeature" data-id="${testimonial.id}" data-toggle="tooltip" title="Unfeature">
                                        <i class="fas fa-star-half-alt"></i>
                                    </button>
                                `}
                                ${testimonial.status === 'approved' && !testimonial.is_featured ? `
                                    <button class="btn btn-sm btn-success testimonial-action-btn" data-action="feature" data-id="${testimonial.id}" data-toggle="tooltip" title="Feature">
                                        <i class="fas fa-star"></i>
                                    </button>
                                ` : ''}
                                ${testimonial.status === 'approved' ? `
                                    <button class="btn btn-sm btn-danger testimonial-action-btn" data-action="reject" data-id="${testimonial.id}" data-toggle="tooltip" title="Reject">
                                        <i class="fas fa-times"></i>
                                    </button>
                                ` : ''}
                                <button class="btn btn-sm btn-secondary testimonial-action-btn" data-action="delete" data-id="${testimonial.id}" data-toggle="tooltip" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        createTestimonialTableRow(testimonial) {
            const stars = this.generateStarRating(testimonial.rating);
            const statusClass = `status-${testimonial.status}`;
            const avatarUrl = testimonial.guest_avatar || `https://randomuser.me/api/portraits/${testimonial.guest_gender || (Math.random() > 0.5 ? 'men' : 'women')}/${Math.floor(Math.random() * 99) + 1}.jpg`;
            
            return `
                <tr data-id="${testimonial.id}" data-status="${testimonial.status}" data-rating="${testimonial.rating}" data-featured="${testimonial.is_featured}">
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="${avatarUrl}" alt="${testimonial.guest_name}" width="40" height="40" class="rounded-circle mr-2">
                            <div>${testimonial.guest_name}</div>
                        </div>
                    </td>
                    <td>
                        <div class="star-rating" style="font-size: 14px;">
                            ${stars}
                        </div>
                    </td>
                    <td>${testimonial.room_type || 'N/A'}, ${testimonial.stay_date ? new Date(testimonial.stay_date).toLocaleDateString('en-US', { month: 'short', year: 'numeric' }) : 'N/A'}</td>
                    <td>${this.truncateText(testimonial.testimonial_text, 80)}</td>
                    <td><span class="testimonial-status-badge ${statusClass}">${testimonial.status}</span> ${testimonial.is_featured ? '<span class="featured-badge">Featured</span>' : ''}</td>
                    <td>${new Date(testimonial.created_at).toLocaleDateString()}</td>
                    <td>
                        <button class="btn btn-sm btn-info testimonial-action-btn" data-action="view" data-id="${testimonial.id}" data-toggle="tooltip" title="View Details">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-primary testimonial-action-btn" data-action="edit" data-id="${testimonial.id}" data-toggle="tooltip" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        ${testimonial.status !== 'approved' ? `
                            <button class="btn btn-sm btn-success testimonial-action-btn" data-action="approve" data-id="${testimonial.id}" data-toggle="tooltip" title="Approve">
                                <i class="fas fa-check"></i>
                            </button>
                        ` : `
                            <button class="btn btn-sm btn-warning testimonial-action-btn" data-action="unfeature" data-id="${testimonial.id}" data-toggle="tooltip" title="Unfeature">
                                <i class="fas fa-star-half-alt"></i>
                            </button>
                        `}
                        ${testimonial.status === 'approved' && !testimonial.is_featured ? `
                            <button class="btn btn-sm btn-success testimonial-action-btn" data-action="feature" data-id="${testimonial.id}" data-toggle="tooltip" title="Feature">
                                <i class="fas fa-star"></i>
                            </button>
                        ` : ''}
                        ${testimonial.status === 'approved' ? `
                            <button class="btn btn-sm btn-danger testimonial-action-btn" data-action="reject" data-id="${testimonial.id}" data-toggle="tooltip" title="Reject">
                                <i class="fas fa-times"></i>
                            </button>
                        ` : ''}
                        <button class="btn btn-sm btn-secondary testimonial-action-btn" data-action="delete" data-id="${testimonial.id}" data-toggle="tooltip" title="Delete">
                            <i class="fas fa-trash"></i>
                        </button>
                    </td>
                </tr>
            `;
        }

        generateStarRating(rating) {
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                if (i <= rating) {
                    stars += '<i class="fas fa-star"></i>';
                } else if (i - 0.5 <= rating) {
                    stars += '<i class="fas fa-star-half-alt"></i>';
                } else {
                    stars += '<i class="far fa-star"></i>';
                }
            }
            return stars;
        }

        truncateText(text, maxLength) {
            if (!text) return '';
            if (text.length <= maxLength) return text;
            return text.substr(0, maxLength) + '...';
        }

        updatePagination(pagination) {
            const paginationContainer = $('#testimonialsPagination');
            const paginationInfo = $('#paginationInfo');
            
            paginationContainer.empty();
            
            if (pagination.total_pages <= 1) {
                paginationInfo.text(`Showing ${pagination.total} entries`);
                return;
            }
            
            const startItem = ((pagination.current_page - 1) * pagination.per_page) + 1;
            const endItem = Math.min(startItem + pagination.per_page - 1, pagination.total);
            
            paginationInfo.text(`Showing ${startItem} to ${endItem} of ${pagination.total} entries`);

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

        filterByStatus(event) {
            $('.status-filter').removeClass('active');
            $(event.target).addClass('active');
            
            this.currentStatus = $(event.target).data('status');
            this.currentPage = 1;
            this.loadTestimonials();
        }

        applyFilters() {
            this.currentFilters = {
                rating: $('#ratingFilter').val(),
                status: $('#statusFilter').val(),
                room_type: $('#roomTypeFilter').val(),
                search: $('#searchFilter').val()
            };
            
            this.currentSort = $('#sortFilter').val();
            this.currentPage = 1;
            
            this.loadTestimonials();
            $('#filterCollapse').collapse('hide');
        }

        resetFilters() {
            $('#ratingFilter').val('');
            $('#statusFilter').val('');
            $('#roomTypeFilter').val('');
            $('#searchFilter').val('');
            $('#sortFilter').val('newest');
            
            this.currentFilters = {};
            this.currentSort = 'newest';
            this.currentPage = 1;
            
            $('.status-filter').removeClass('active');
            $('.status-filter[data-status="all"]').addClass('active');
            this.currentStatus = 'all';
            
            this.loadTestimonials();
        }

        toggleView(event) {
            if ($(event.target).attr('id') === 'gridView') {
                $('#testimonialsGrid').removeClass('d-none');
                $('#testimonialsTable').addClass('d-none');
            } else {
                $('#testimonialsGrid').addClass('d-none');
                $('#testimonialsTable').removeClass('d-none');
            }
        }

        async handleTestimonialAction(event) {
            const button = $(event.target).closest('.testimonial-action-btn');
            const action = button.data('action');
            const id = button.data('id');
            
            try {
                switch (action) {
                    case 'view':
                        await this.viewTestimonial(id);
                        break;
                    case 'edit':
                        await this.editTestimonial(id);
                        break;
                    case 'approve':
                        await this.updateTestimonialStatus(id, 'approved');
                        break;
                    case 'reject':
                        await this.updateTestimonialStatus(id, 'rejected');
                        break;
                    case 'feature':
                        await this.toggleFeatured(id, true);
                        break;
                    case 'unfeature':
                        await this.toggleFeatured(id, false);
                        break;
                    case 'delete':
                        await this.deleteTestimonial(id);
                        break;
                }
            } catch (error) {
                console.error('Error performing action:', error);
                toastr.error('Failed to perform action');
            }
        }

        async viewTestimonial(id) {
            try {
                const response = await fetch(`/admin/ajax/testimonials_api.php?action=get_testimonial&id=${id}`);
                const data = await response.json();
                
                if (data.success) {
                    const testimonial = data.data;
                    const avatarUrl = testimonial.guest_avatar || `https://randomuser.me/api/portraits/${testimonial.guest_gender || (Math.random() > 0.5 ? 'men' : 'women')}/${Math.floor(Math.random() * 99) + 1}.jpg`;
                    
                    $('#viewAvatar').attr('src', avatarUrl);
                    $('#viewStarRating').html(this.generateStarRating(testimonial.rating));
                    $('#viewGuestName').text(testimonial.guest_name);
                    $('#viewEmail').text(testimonial.guest_email || 'No email provided');
                    $('#viewStayDetails').text(`${testimonial.room_type || 'N/A'}, ${testimonial.stay_date ? new Date(testimonial.stay_date).toLocaleDateString() : 'N/A'}`);
                    $('#viewTestimonialText').text(testimonial.testimonial_text);
                    $('#viewCreatedAt').text(new Date(testimonial.created_at).toLocaleString());
                    $('#viewUpdatedAt').text(new Date(testimonial.updated_at).toLocaleString());
                    
                    // Set status badge
                    const statusBadge = $('#viewStatusBadge');
                    statusBadge.removeClass('status-approved status-pending status-rejected').addClass(`status-${testimonial.status}`).text(testimonial.status);
                    
                    // Show/hide featured badge
                    if (testimonial.is_featured) {
                        $('#viewFeaturedBadge').removeClass('d-none');
                    } else {
                        $('#viewFeaturedBadge').addClass('d-none');
                    }
                    
                    $('#viewTestimonialModal').modal('show');
                } else {
                    toastr.error('Failed to load testimonial details');
                }
            } catch (error) {
                console.error('Error viewing testimonial:', error);
                toastr.error('Failed to load testimonial details');
            }
        }

        async editTestimonial(id) {
            try {
                const response = await fetch(`/admin/ajax/testimonials_api.php?action=get_testimonial&id=${id}`);
                const data = await response.json();
                
                if (data.success) {
                    const testimonial = data.data;
                    
                    $('#editTestimonialId').val(testimonial.id);
                    $('#editGuestName').val(testimonial.guest_name);
                    $('#editGuestEmail').val(testimonial.guest_email || '');
                    $('#editStayDate').val(testimonial.stay_date || '');
                    $('#editRoomType').val(testimonial.room_type || '');
                    $('#editTestimonialText').val(testimonial.testimonial_text);
                    $('#editTestimonialStatus').val(testimonial.status);
                    $('#editFeaturedTestimonial').prop('checked', testimonial.is_featured == 1);
                    
                    // Set rating stars
                    this.setRatingStars(testimonial.rating, 'edit');
                    $('#editRatingValue').val(testimonial.rating);
                    
                    $('#editTestimonialModal').modal('show');
                } else {
                    toastr.error('Failed to load testimonial details');
                }
            } catch (error) {
                console.error('Error loading testimonial:', error);
                toastr.error('Failed to load testimonial details');
            }
        }

        async updateTestimonialStatus(id, status) {
            if (!confirm(`Are you sure you want to ${status} this testimonial?`)) {
                return;
            }
            
            try {
                const response = await fetch('/admin/ajax/testimonials_api.php?action=update_status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id, status })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    toastr.success(`Testimonial ${status} successfully`);
                    this.loadTestimonials();
                    this.loadTestimonialStats();
                } else {
                    toastr.error(data.error || `Failed to ${status} testimonial`);
                }
            } catch (error) {
                console.error(`Error ${status} testimonial:`, error);
                toastr.error(`Failed to ${status} testimonial`);
            }
        }

        async toggleFeatured(id, featured) {
            const action = featured ? 'feature' : 'unfeature';
            
            if (!confirm(`Are you sure you want to ${action} this testimonial?`)) {
                return;
            }
            
            try {
                const response = await fetch('/admin/ajax/testimonials_api.php?action=toggle_featured', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id, featured: featured ? 1 : 0 })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    toastr.success(`Testimonial ${action}d successfully`);
                    this.loadTestimonials();
                    this.loadTestimonialStats();
                } else {
                    toastr.error(data.error || `Failed to ${action} testimonial`);
                }
            } catch (error) {
                console.error(`Error ${action} testimonial:`, error);
                toastr.error(`Failed to ${action} testimonial`);
            }
        }

        async deleteTestimonial(id) {
            if (!confirm('Are you sure you want to delete this testimonial? This action cannot be undone.')) {
                return;
            }
            
            try {
                const response = await fetch('/admin/ajax/testimonials_api.php?action=delete_testimonial', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    toastr.success('Testimonial deleted successfully');
                    this.loadTestimonials();
                    this.loadTestimonialStats();
                } else {
                    toastr.error(data.error || 'Failed to delete testimonial');
                }
            } catch (error) {
                console.error('Error deleting testimonial:', error);
                toastr.error('Failed to delete testimonial');
            }
        }

        handlePagination(event) {
            event.preventDefault();
            const page = $(event.target).data('page');
            
            if (page && page !== this.currentPage) {
                this.currentPage = page;
                this.loadTestimonials();
            }
        }

        setRating(event, formType) {
            const rating = $(event.target).data('rating');
            const ratingValue = formType === 'add' ? $('#ratingValue') : $('#editRatingValue');
            const ratingContainer = formType === 'add' ? $('#testimonialRating') : $('#editTestimonialRating');
            
            ratingValue.val(rating);
            
            // Highlight stars up to the clicked one
            ratingContainer.find('i').each(function() {
                if ($(this).data('rating') <= rating) {
                    $(this).removeClass('far').addClass('fas');
                } else {
                    $(this).removeClass('fas').addClass('far');
                }
            });
        }

        setRatingStars(rating, formType) {
            const ratingContainer = formType === 'add' ? $('#testimonialRating') : $('#editTestimonialRating');
            
            ratingContainer.find('i').each(function() {
                if ($(this).data('rating') <= rating) {
                    $(this).removeClass('far').addClass('fas');
                } else {
                    $(this).removeClass('fas').addClass('far');
                }
            });
        }

   async saveTestimonial() {
    const formData = new FormData($('#addTestimonialForm')[0]);
    
    // Validate required fields
    if (!$('#guestName').val() || !$('#ratingValue').val() || $('#ratingValue').val() == '0' || !$('#testimonialText').val()) {
        toastr.error('Please fill in all required fields');
        return;
    }
    
    $('#saveTestimonial').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');

    try {
        const response = await fetch('/admin/ajax/testimonials_api.php?action=add_testimonial', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();

        if (data.success) {
            toastr.success('Testimonial added successfully');
            $('#addTestimonialModal').modal('hide');
            $('#addTestimonialForm')[0].reset();
            // Reset star rating
            $('#testimonialRating i').removeClass('fas').addClass('far');
            $('#ratingValue').val('0');
            $('.custom-file-label').html('Choose file');
            this.loadTestimonials();
            this.loadTestimonialStats();
        } else {
            toastr.error(data.error || 'Failed to add testimonial');
        }
    } catch (error) {
        console.error('Error adding testimonial:', error);
        toastr.error('Failed to add testimonial');
    } finally {
        $('#saveTestimonial').prop('disabled', false).html('Save Testimonial');
    }
}
        async updateTestimonial() {
            const formData = new FormData($('#editTestimonialForm')[0]);
            
            // Validate required fields
            if (!$('#editGuestName').val() || !$('#editRatingValue').val() || $('#editRatingValue').val() == '0' || !$('#editTestimonialText').val()) {
                toastr.error('Please fill in all required fields');
                return;
            }
            
            $('#updateTestimonial').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Updating...');

            try {
                const response = await fetch('/admin/ajax/testimonials_api.php?action=update_testimonial', {
                    method: 'POST',
                    body: formData
                });
                
                const data = await response.json();

                if (data.success) {
                    toastr.success('Testimonial updated successfully');
                    $('#editTestimonialModal').modal('hide');
                    this.loadTestimonials();
                    this.loadTestimonialStats();
                } else {
                    toastr.error(data.error || 'Failed to update testimonial');
                }
            } catch (error) {
                console.error('Error updating testimonial:', error);
                toastr.error('Failed to update testimonial');
            } finally {
                $('#updateTestimonial').prop('disabled', false).html('Update Testimonial');
            }
        }
    }

    // Initialize when document is ready
    $(document).ready(function() {
        // Initialize testimonials manager
        window.testimonialsManager = new TestimonialsManager();
        
        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Toggle filter section
        $('.filter-card .card-header').click(function() {
            $(this).find('.fa-chevron-down').toggleClass('fa-rotate-180');
        });
        
        // Reset form when modal is closed
        $('#addTestimonialModal').on('hidden.bs.modal', function () {
            $('#addTestimonialForm')[0].reset();
            $('#testimonialRating i').removeClass('fas').addClass('far');
            $('#ratingValue').val('0');
            $('.custom-file-label').html('Choose file');
        });
        
        $('#editTestimonialModal').on('hidden.bs.modal', function () {
            $('#editTestimonialForm')[0].reset();
        });
    });
</script>
</body>
</html>