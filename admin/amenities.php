<?php
// amenities.php
include("includes/db.php");
include("includes/nav.php");
include("includes/sidebar.php");
?>


    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Amenities Management</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.php">Home</a></li>
                            <li class="breadcrumb-item active">Amenities</li>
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
                                <h3 id="total-amenities">0</h3>
                                <p>Total Amenities</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-concierge-bell"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3 id="active-amenities">0</h3>
                                <p>Active Amenities</p>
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
                                <h3 id="inactive-amenities">0</h3>
                                <p>Inactive Amenities</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-6">
                        <div class="small-box bg-primary">
                            <div class="inner">
                                <h3 id="category-count">0</h3>
                                <p>Amenity Categories</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-tags"></i>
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
                                <h3 class="card-title">All Amenities</h3>
                                <div class="card-tools">
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#addAmenityModal">
                                        <i class="fas fa-plus"></i> Add New Amenity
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
                                                                <option value="active">Active</option>
                                                                <option value="inactive">Inactive</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Category</label>
                                                            <select class="form-control" id="categoryFilter">
                                                                <option value="">All Categories</option>
                                                                <!-- Categories will be populated by AJAX -->
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Sort By</label>
                                                            <select class="form-control" id="sortFilter">
                                                                <option value="name">Name (A-Z)</option>
                                                                <option value="name_desc">Name (Z-A)</option>
                                                                <option value="category">Category</option>
                                                                <option value="recent">Most Recent</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-group">
                                                            <label>Search</label>
                                                            <div class="input-group">
                                                                <input type="text" class="form-control" id="searchInput" placeholder="Search amenities...">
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

                                <!-- Category Filter Buttons -->
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="d-flex flex-wrap" id="categoryFilterButtons">
                                            <button class="btn btn-outline-primary category-filter active" data-category="all">
                                                All Amenities
                                            </button>
                                            <!-- Category buttons will be populated by AJAX -->
                                        </div>
                                    </div>
                                </div>

                                <!-- Loading indicator -->
                                <div id="loadingIndicator" class="text-center py-5">
                                    <i class="fas fa-spinner fa-spin fa-3x"></i>
                                    <p class="mt-2">Loading amenities...</p>
                                </div>

                                <!-- No amenities message -->
                                <div id="noAmenitiesMessage" class="text-center py-5 d-none">
                                    <i class="fas fa-concierge-bell fa-3x text-muted"></i>
                                    <h4 class="mt-3">No amenities found</h4>
                                    <p class="text-muted">Try adjusting your filters or add a new amenity.</p>
                                </div>

                                <!-- Amenities Grid View -->
                                <div class="row" id="amenitiesGrid">
                                    <!-- Content will be populated by AJAX -->
                                </div>

                                <!-- Amenities Table View (Hidden by default) -->
                                <div class="table-responsive d-none" id="amenitiesTable">
                                    <table class="table table-bordered table-hover">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Category</th>
                                                <th>Description</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="amenitiesTableBody">
                                            <!-- Content will be populated by AJAX -->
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
                                        <div class="dataTables_info" id="paginationInfo">Showing 0 to 0 of 0 entries</div>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="pagination pagination-sm float-right" id="pagination">
                                            <!-- Pagination will be populated by AJAX -->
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

<!-- Add Amenity Modal -->
<div class="modal fade" id="addAmenityModal" tabindex="-1" role="dialog" aria-labelledby="addAmenityModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addAmenityModalLabel">Add New Amenity</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addAmenityForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="amenityName">Amenity Name *</label>
                        <input type="text" class="form-control" id="amenityName" name="name" placeholder="Enter amenity name" required>
                    </div>
                    <div class="form-group">
                        <label for="amenityCategory">Category *</label>
                        <select class="form-control" id="amenityCategory" name="category" required>
                            <option value="room">Room Amenities</option>
                            <option value="bathroom">Bathroom</option>
                            <option value="food">Food & Beverage</option>
                            <option value="recreation">Recreation</option>
                            <option value="business">Business Services</option>
                            <option value="general">General</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="amenityDescription">Description *</label>
                        <textarea class="form-control" id="amenityDescription" name="description" rows="3" placeholder="Enter amenity description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="amenityIcon">Icon</label>
                        <select class="form-control" id="amenityIcon" name="icon">
                            <option value="fa-wifi">Wi-Fi</option>
                            <option value="fa-tv">Television</option>
                            <option value="fa-snowflake">Air Conditioning</option>
                            <option value="fa-utensils">Dining</option>
                            <option value="fa-swimming-pool">Pool</option>
                            <option value="fa-spa">Spa</option>
                            <option value="fa-dumbbell">Fitness Center</option>
                            <option value="fa-car">Parking</option>
                            <option value="fa-concierge-bell">Concierge</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="amenityImage">Image</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="amenityImage" name="image" accept="image/jpeg,image/png,image/gif">
                            <label class="custom-file-label" for="amenityImage">Choose file</label>
                        </div>
                        <small class="form-text text-muted">Allowed formats: JPG, PNG, GIF. Max size: 5MB</small>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="amenityStatus" name="status" value="active" checked>
                        <label class="form-check-label" for="amenityStatus">Active</label>
                    </div>
                    <input type="hidden" name="action" value="create">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveAmenity">Save Amenity</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Amenity Modal -->
<div class="modal fade" id="editAmenityModal" tabindex="-1" role="dialog" aria-labelledby="editAmenityModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editAmenityModalLabel">Edit Amenity</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editAmenityForm" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="editAmenityName">Amenity Name *</label>
                        <input type="text" class="form-control" id="editAmenityName" name="name" placeholder="Enter amenity name" required>
                    </div>
                    <div class="form-group">
                        <label for="editAmenityCategory">Category *</label>
                        <select class="form-control" id="editAmenityCategory" name="category" required>
                            <option value="room">Room Amenities</option>
                            <option value="bathroom">Bathroom</option>
                            <option value="food">Food & Beverage</option>
                            <option value="recreation">Recreation</option>
                            <option value="business">Business Services</option>
                            <option value="general">General</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editAmenityDescription">Description *</label>
                        <textarea class="form-control" id="editAmenityDescription" name="description" rows="3" placeholder="Enter amenity description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="editAmenityIcon">Icon</label>
                        <select class="form-control" id="editAmenityIcon" name="icon">
                            <option value="fa-wifi">Wi-Fi</option>
                            <option value="fa-tv">Television</option>
                            <option value="fa-snowflake">Air Conditioning</option>
                            <option value="fa-utensils">Dining</option>
                            <option value="fa-swimming-pool">Pool</option>
                            <option value="fa-spa">Spa</option>
                            <option value="fa-dumbbell">Fitness Center</option>
                            <option value="fa-car">Parking</option>
                            <option value="fa-concierge-bell">Concierge</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="editAmenityImage">Image</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="editAmenityImage" name="image" accept="image/jpeg,image/png,image/gif">
                            <label class="custom-file-label" for="editAmenityImage">Choose file</label>
                        </div>
                        <small class="form-text text-muted">Allowed formats: JPG, PNG, GIF. Max size: 5MB</small>
                        <div id="currentImageContainer" class="mt-2"></div>
                    </div>
                    <div class="form-check mb-3">
                        <input type="checkbox" class="form-check-input" id="editAmenityStatus" name="status" value="active">
                        <label class="form-check-label" for="editAmenityStatus">Active</label>
                    </div>
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" id="editAmenityId" name="id">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="updateAmenity">Update Amenity</button>
            </div>
        </div>
    </div>
</div>

<!-- View Amenity Modal -->
<div class="modal fade" id="viewAmenityModal" tabindex="-1" role="dialog" aria-labelledby="viewAmenityModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewAmenityModalLabel">Amenity Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
        <div id="viewAmenityImage" class="mb-3" style="min-height: 150px; display: flex; justify-content: center; align-items: center;"></div>
        <h4 id="viewAmenityName"></h4>
        <div class="mb-2">
            <span id="viewAmenityCategory" class="category-badge"></span>
            <span id="viewAmenityStatus" class="amenity-status-badge"></span>
        </div>
    </div>
                <div class="form-group">
                    <label>Description</label>
                    <p id="viewAmenityDescription" class="form-control-static"></p>
                </div>
                <div class="form-group">
                    <label>Icon</label>
                    <p id="viewAmenityIcon" class="form-control-static"></p>
                </div>
                <div class="form-group">
                    <label>Created Date</label>
                    <p id="viewAmenityCreated" class="form-control-static"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteAmenityModal" tabindex="-1" role="dialog" aria-labelledby="deleteAmenityModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteAmenityModalLabel">Confirm Delete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the amenity "<span id="deleteAmenityName"></span>"?</p>
                <p class="text-danger">This action cannot be undone.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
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

<!-- Custom scripts -->
<script>
    $(document).ready(function() {
        // Global variables
        let currentAmenities = [];
        let currentPage = 1;
        const itemsPerPage = 6;
        let currentCategory = 'all';
        let currentStatus = '';
        let currentSort = 'name';
        let currentSearch = '';
        let categories = [];

        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
        
        // Load amenities data
        loadAmenities();
        
        // Toggle filter section
        $('.filter-card .card-header').click(function() {
            $(this).find('.fa-chevron-down').toggleClass('fa-rotate-180');
        });
        
        // Apply filters button
        $('#applyFilters').click(function() {
            currentStatus = $('#statusFilter').val();
            currentCategory = $('#categoryFilter').val();
            currentSort = $('#sortFilter').val();
            currentSearch = $('#searchInput').val();
            currentPage = 1;
            
            filterAndDisplayAmenities();
            
            // Close the filter section
            $('#filterCollapse').collapse('hide');
        });
        
        // Search button
        $('#searchButton').click(function() {
            currentSearch = $('#searchInput').val();
            currentPage = 1;
            filterAndDisplayAmenities();
        });
        
        // Reset filters button
        $('#resetFilters').click(function() {
            $('#statusFilter').val('');
            $('#categoryFilter').val('');
            $('#sortFilter').val('name');
            $('#searchInput').val('');
            currentStatus = '';
            currentCategory = 'all';
            currentSort = 'name';
            currentSearch = '';
            currentPage = 1;
            
            // Reset category buttons
            $('.category-filter').removeClass('active');
            $('.category-filter[data-category="all"]').addClass('active');
            
            filterAndDisplayAmenities();
        });
        
        // Category filter buttons
        $(document).on('click', '.category-filter', function() {
            $('.category-filter').removeClass('active');
            $(this).addClass('active');
            
            currentCategory = $(this).data('category');
            currentPage = 1;
            filterAndDisplayAmenities();
        });
        
        // View toggle
        $('input[name="viewOptions"]').change(function() {
            if ($(this).attr('id') === 'gridView') {
                $('#amenitiesGrid').removeClass('d-none');
                $('#amenitiesTable').addClass('d-none');
            } else {
                $('#amenitiesGrid').addClass('d-none');
                $('#amenitiesTable').removeClass('d-none');
            }
        });
        
        // Save new amenity
        $('#saveAmenity').click(function() {
            const formData = new FormData($('#addAmenityForm')[0]);
            
            $.ajax({
                url: '/admin/ajax/amenities_api.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#saveAmenity').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');
                },
                success: function(response) {
                    try {
                        console.log("Server response:", response); // Debugging
                        const result = typeof response === 'string' ? JSON.parse(response) : response;
                        if (result.success) {
                            $('#addAmenityModal').modal('hide');
                            showAlert('success', 'Amenity added successfully!');
                            resetAddForm();
                            loadAmenities(); // Reload all amenities
                        } else {
                            showAlert('danger', 'Error: ' + (result.error || 'Unknown error'));
                        }
                    } catch (e) {
                        console.error("JSON Parse Error:", e, "Response:", response);
                        showAlert('danger', 'Error parsing server response. Check console for details.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    showAlert('danger', 'Error: ' + error);
                },
                complete: function() {
                    $('#saveAmenity').prop('disabled', false).html('Save Amenity');
                }
            });
        });
        
        // Update amenity
        $('#updateAmenity').click(function() {
            const formData = new FormData($('#editAmenityForm')[0]);
            
            $.ajax({
                url: '/admin/ajax/amenities_api.php',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $('#updateAmenity').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Updating...');
                },
                success: function(response) {
                    try {
                        const result = typeof response === 'string' ? JSON.parse(response) : response;
                        if (result.success) {
                            $('#editAmenityModal').modal('hide');
                            showAlert('success', 'Amenity updated successfully!');
                            loadAmenities(); // Reload all amenities
                        } else {
                            showAlert('danger', 'Error: ' + (result.error || 'Unknown error'));
                        }
                    } catch (e) {
                        console.error("JSON Parse Error:", e, "Response:", response);
                        showAlert('danger', 'Error parsing server response. Check console for details.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    showAlert('danger', 'Error: ' + error);
                },
                complete: function() {
                    $('#updateAmenity').prop('disabled', false).html('Update Amenity');
                }
            });
        });
        
        // View amenity details
        $(document).on('click', '.view-amenity', function() {
    const amenityId = $(this).data('id');
    const amenity = currentAmenities.find(a => a.id == amenityId);
    
    if (amenity) {
        $('#viewAmenityName').text(amenity.name);
        $('#viewAmenityDescription').text(amenity.description);
        $('#viewAmenityCategory').text(amenity.category.charAt(0).toUpperCase() + amenity.category.slice(1));
        $('#viewAmenityStatus').text(amenity.status.charAt(0).toUpperCase() + amenity.status.slice(1))
            .removeClass('status-active status-inactive')
            .addClass('status-' + amenity.status);
        $('#viewAmenityIcon').text(amenity.icon || 'None');
        $('#viewAmenityCreated').text(amenity.created_at || 'Unknown');
        
        // Set image or icon - REMOVE height constraint
        if (amenity.image) {
            $('#viewAmenityImage').html('<img src="/admin/ajax/' + amenity.image + '" alt="' + amenity.name + '" class="img-fluid" style="max-width: 100%;">');
        } else {
            $('#viewAmenityImage').html('<i class="fas ' + (amenity.icon || 'fa-concierge-bell') + ' fa-3x"></i>');
        }
        
        $('#viewAmenityModal').modal('show');
    }
});
        
        // Edit amenity
        $(document).on('click', '.edit-amenity', function() {
            const amenityId = $(this).data('id');
            const amenity = currentAmenities.find(a => a.id == amenityId);
            
            if (amenity) {
                $('#editAmenityId').val(amenity.id);
                $('#editAmenityName').val(amenity.name);
                $('#editAmenityCategory').val(amenity.category);
                $('#editAmenityDescription').val(amenity.description);
                $('#editAmenityIcon').val(amenity.icon || 'fa-concierge-bell');
                $('#editAmenityStatus').prop('checked', amenity.status === 'active');
                
                // Show current image if exists
                if (amenity.image) {
                    $('#currentImageContainer').html(
                        '<p>Current Image:</p>' +
                        '<img src="/admin/ajax/' + amenity.image + '" alt="Current image" class="img-fluid rounded" style="max-height: 100px;">'
                    );
                } else {
                    $('#currentImageContainer').html('<p>No image uploaded</p>');
                }
                
                $('#editAmenityModal').modal('show');
            }
        });
        
        // Toggle amenity status
        $(document).on('click', '.toggle-status', function() {
            const amenityId = $(this).data('id');
            const newStatus = $(this).data('status');
            const button = $(this);
            
            button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');
            
            $.ajax({
                url: '/admin/ajax/amenities_api.php',
                type: 'POST',
                data: {
                    action: 'toggle-status',
                    id: amenityId,
                    status: newStatus
                },
                success: function(response) {
                    try {
                        const result = typeof response === 'string' ? JSON.parse(response) : response;
                        if (result.success) {
                            showAlert('success', 'Amenity status updated successfully!');
                            loadAmenities(); // Reload all amenities
                        } else {
                            showAlert('danger', 'Error: ' + (result.error || 'Unknown error'));
                            button.prop('disabled', false).html(newStatus === 'active' ? 
                                '<i class="fas fa-check"></i>' : '<i class="fas fa-times"></i>');
                        }
                    } catch (e) {
                        console.error("JSON Parse Error:", e, "Response:", response);
                        showAlert('danger', 'Error parsing server response. Check console for details.');
                        button.prop('disabled', false).html(newStatus === 'active' ? 
                            '<i class="fas fa-check"></i>' : '<i class="fas fa-times"></i>');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    showAlert('danger', 'Error: ' + error);
                    button.prop('disabled', false).html(newStatus === 'active' ? 
                        '<i class="fas fa-check"></i>' : '<i class="fas fa-times"></i>');
                }
            });
        });
        
        // Delete amenity
        $(document).on('click', '.delete-amenity', function() {
            const amenityId = $(this).data('id');
            const amenityName = $(this).data('name');
            
            $('#deleteAmenityName').text(amenityName);
            $('#deleteAmenityModal').data('id', amenityId).modal('show');
        });
        
        // Confirm delete
        $('#confirmDelete').click(function() {
            const amenityId = $('#deleteAmenityModal').data('id');
            
            $('#confirmDelete').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Deleting...');
            
            $.ajax({
                url: '/admin/ajax/amenities_api.php',
                type: 'POST',
                data: {
                    action: 'delete',
                    id: amenityId
                },
                success: function(response) {
                    try {
                        const result = typeof response === 'string' ? JSON.parse(response) : response;
                        if (result.success) {
                            $('#deleteAmenityModal').modal('hide');
                            showAlert('success', 'Amenity deleted successfully!');
                            loadAmenities(); // Reload all amenities
                        } else {
                            showAlert('danger', 'Error: ' + (result.error || 'Unknown error'));
                        }
                    } catch (e) {
                        console.error("JSON Parse Error:", e, "Response:", response);
                        showAlert('danger', 'Error parsing server response. Check console for details.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    showAlert('danger', 'Error: ' + error);
                },
                complete: function() {
                    $('#confirmDelete').prop('disabled', false).html('Delete');
                }
            });
        });
        
        // Update custom file input label
        $('.custom-file-input').on('change', function() {
            let fileName = $(this).val().split('\\').pop();
            $(this).next('.custom-file-label').addClass("selected").html(fileName);
        });
        
        // Function to load amenities
        function loadAmenities() {
            $('#loadingIndicator').removeClass('d-none');
            $('#amenitiesGrid').addClass('d-none');
            $('#amenitiesTable').addClass('d-none');
            $('#noAmenitiesMessage').addClass('d-none');
            
            $.ajax({
                url: '/admin/ajax/amenities_api.php',
                type: 'GET',
                data: {
                    action: 'read'
                },
                success: function(response) {
                    try {
                        console.log("Server response:", response); // Debugging
                        const result = typeof response === 'string' ? JSON.parse(response) : response;
                        if (result.success) {
                            currentAmenities = result.data;
                            updateStats(result.stats);
                            updateCategoryFilters(result.stats.categories);
                            filterAndDisplayAmenities();
                        } else {
                            showAlert('danger', 'Error: ' + (result.error || 'Unknown error'));
                        }
                    } catch (e) {
                        console.error("JSON Parse Error:", e, "Response:", response);
                        showAlert('danger', 'Error parsing server response. Check console for details.');
                        
                        // Fallback: Show empty state
                        $('#noAmenitiesMessage').removeClass('d-none');
                    }
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error:", status, error);
                    showAlert('danger', 'Error: ' + error);
                    
                    // Fallback: Show empty state
                    $('#noAmenitiesMessage').removeClass('d-none');
                },
                complete: function() {
                    $('#loadingIndicator').addClass('d-none');
                }
            });
        }
        
        // Function to filter and display amenities
        function filterAndDisplayAmenities() {
            let filteredAmenities = [...currentAmenities];
            
            // Apply category filter
            if (currentCategory !== 'all') {
                filteredAmenities = filteredAmenities.filter(amenity => amenity.category === currentCategory);
            }
            
            // Apply status filter
            if (currentStatus) {
                filteredAmenities = filteredAmenities.filter(amenity => amenity.status === currentStatus);
            }
            
            // Apply search filter
            if (currentSearch) {
                const searchTerm = currentSearch.toLowerCase();
                filteredAmenities = filteredAmenities.filter(amenity => 
                    amenity.name.toLowerCase().includes(searchTerm) || 
                    amenity.description.toLowerCase().includes(searchTerm) ||
                    amenity.category.toLowerCase().includes(searchTerm)
                );
            }
            
            // Apply sorting
            switch (currentSort) {
                case 'name_desc':
                    filteredAmenities.sort((a, b) => b.name.localeCompare(a.name));
                    break;
                case 'category':
                    filteredAmenities.sort((a, b) => a.category.localeCompare(b.category) || a.name.localeCompare(b.name));
                    break;
                case 'recent':
                    // Assuming there's a created_at field, otherwise sort by ID
                    filteredAmenities.sort((a, b) => {
                        if (a.created_at && b.created_at) {
                            return new Date(b.created_at) - new Date(a.created_at);
                        }
                        return b.id - a.id;
                    });
                    break;
                default: // 'name'
                    filteredAmenities.sort((a, b) => a.name.localeCompare(b.name));
            }
            
            // Update pagination
            updatePagination(filteredAmenities);
            
            // Get current page items
            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const pageItems = filteredAmenities.slice(startIndex, endIndex);
            
            // Display amenities
            if (pageItems.length === 0) {
                $('#noAmenitiesMessage').removeClass('d-none');
                $('#amenitiesGrid').addClass('d-none');
                $('#amenitiesTable').addClass('d-none');
            } else {
                $('#noAmenitiesMessage').addClass('d-none');
                displayAmenitiesGrid(pageItems);
                displayAmenitiesTable(pageItems);
                
                // Show the active view
                if ($('#gridView').is(':checked')) {
                    $('#amenitiesGrid').removeClass('d-none');
                } else {
                    $('#amenitiesTable').removeClass('d-none');
                }
            }
        }
        
        // Function to display amenities in grid view
        function displayAmenitiesGrid(amenities) {
            let html = '';
            
            amenities.forEach(amenity => {
                html += `
                    <div class="col-md-4 col-sm-6 amenity-item" 
                         data-category="${amenity.category}" 
                         data-status="${amenity.status}"
                         data-id="${amenity.id}">
                        <div class="card amenity-card">
                            <div class="card-body text-center">
                                ${amenity.image ? 
                                    `<img src="/admin/ajax/${amenity.image}" alt="${amenity.name}" class="img-fluid rounded mb-3" style="max-height: 150px; object-fit: cover;">` : 
                                    `<div class="amenity-icon"><i class=" fas ${amenity.icon || 'fas fa-concierge-bell'}"></i></div>`
                                }
                                <h5 class="card-title">${amenity.name}</h5>
                                <p class="card-text">${amenity.description}</p>
                                <div class="mb-2">
                                    <span class="category-badge">${amenity.category.charAt(0).toUpperCase() + amenity.category.slice(1)}</span>
                                    <span class="amenity-status-badge status-${amenity.status}">${amenity.status.charAt(0).toUpperCase() + amenity.status.slice(1)}</span>
                                </div>
                                <div class="btn-group action-buttons">
                                    <button class="btn btn-sm btn-info view-amenity" data-id="${amenity.id}" data-toggle="tooltip" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-primary edit-amenity" data-id="${amenity.id}" data-toggle="tooltip" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    ${amenity.status === 'active' ? 
                                        `<button class="btn btn-sm btn-danger toggle-status" data-id="${amenity.id}" data-status="inactive" data-toggle="tooltip" title="Deactivate">
                                            <i class="fas fa-times"></i>
                                        </button>` : 
                                        `<button class="btn btn-sm btn-success toggle-status" data-id="${amenity.id}" data-status="active" data-toggle="tooltip" title="Activate">
                                            <i class="fas fa-check"></i>
                                        </button>`
                                    }
                                    <button class="btn btn-sm btn-danger delete-amenity" data-id="${amenity.id}" data-name="${amenity.name}" data-toggle="tooltip" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            $('#amenitiesGrid').html(html);
            $('[data-toggle="tooltip"]').tooltip();
        }
        
        // Function to display amenities in table view
        function displayAmenitiesTable(amenities) {
            let html = '';
            
            amenities.forEach(amenity => {
                html += `
                    <tr data-category="${amenity.category}" 
                        data-status="${amenity.status}"
                        data-id="${amenity.id}">
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="fas ${amenity.icon || 'fas fa-concierge-bell'} fa-lg text-primary mr-2"></i>
                                <div>${amenity.name}</div>
                            </div>
                        </td>
                        <td><span class="category-badge">${amenity.category.charAt(0).toUpperCase() + amenity.category.slice(1)}</span></td>
                        <td>${amenity.description}</td>
                        <td><span class="amenity-status-badge status-${amenity.status}">${amenity.status.charAt(0).toUpperCase() + amenity.status.slice(1)}</span></td>
                        <td>
                            <div class="btn-group action-buttons">
                                <button class="btn btn-sm btn-info view-amenity" data-id="${amenity.id}" data-toggle="tooltip" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-primary edit-amenity" data-id="${amenity.id}" data-toggle="tooltip" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </button>
                                ${amenity.status === 'active' ? 
                                    `<button class="btn btn-sm btn-danger toggle-status" data-id="${amenity.id}" data-status="inactive" data-toggle="tooltip" title="Deactivate">
                                        <i class="fas fa-times"></i>
                                    </button>` : 
                                    `<button class="btn btn-sm btn-success toggle-status" data-id="${amenity.id}" data-status="active" data-toggle="tooltip" title="Activate">
                                        <i class="fas fa-check"></i>
                                    </button>`
                                }
                                <button class="btn btn-sm btn-danger delete-amenity" data-id="${amenity.id}" data-name="${amenity.name}" data-toggle="tooltip" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            
            $('#amenitiesTableBody').html(html);
            $('[data-toggle="tooltip"]').tooltip();
        }
        
        // Function to update statistics
        function updateStats(stats) {
            $('#total-amenities').text(stats.total);
            $('#active-amenities').text(stats.active);
            $('#inactive-amenities').text(stats.inactive);
            $('#category-count').text(stats.category_count);
        }
        
        // Function to update category filters
        function updateCategoryFilters(categories) {
            // Update category filter dropdown
            let categoryOptions = '<option value="">All Categories</option>';
            categories.forEach(category => {
                categoryOptions += `<option value="${category}">${category.charAt(0).toUpperCase() + category.slice(1)}</option>`;
            });
            $('#categoryFilter').html(categoryOptions);
            
            // Update category filter buttons
            let categoryButtons = '<button class="btn btn-outline-primary category-filter active" data-category="all">All Amenities</button>';
            categories.forEach(category => {
                categoryButtons += `<button class="btn btn-outline-primary category-filter" data-category="${category}">${category.charAt(0).toUpperCase() + category.slice(1)}</button>`;
            });
            $('#categoryFilterButtons').html(categoryButtons);
        }
        
        // Function to update pagination
        function updatePagination(amenities) {
            const totalItems = amenities.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            
            // Update pagination info
            const startItem = totalItems > 0 ? (currentPage - 1) * itemsPerPage + 1 : 0;
            const endItem = Math.min(currentPage * itemsPerPage, totalItems);
            $('#paginationInfo').text(`Showing ${startItem} to ${endItem} of ${totalItems} entries`);
            
            // Update pagination buttons
            let paginationHtml = '';
            
            if (totalPages <= 1) {
                $('#pagination').html('');
                return;
            }
            
            // Previous button
            if (currentPage > 1) {
                paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${currentPage - 1}">«</a></li>`;
            } else {
                paginationHtml += `<li class="page-item disabled"><a class="page-link" href="#">«</a></li>`;
            }
            
            // Page buttons
            for (let i = 1; i <= totalPages; i++) {
                if (i === currentPage) {
                    paginationHtml += `<li class="page-item active"><a class="page-link" href="#">${i}</a></li>`;
                } else {
                    paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
                }
            }
            
            // Next button
            if (currentPage < totalPages) {
                paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${currentPage + 1}">»</a></li>`;
            } else {
                paginationHtml += `<li class="page-item disabled"><a class="page-link" href="#">»</a></li>`;
            }
            
            $('#pagination').html(paginationHtml);
        }
        
        // Pagination click event
        $(document).on('click', '.page-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page) {
                currentPage = page;
                filterAndDisplayAmenities();
            }
        });
        
        // Function to show alert
        function showAlert(type, message) {
            // Remove any existing alerts first
            $('.alert').alert('close');
            
            const alertHtml = `
                <div class="alert alert-${type} alert-dismissible fade show" role="alert" style="margin: 15px;">
                    ${message}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            `;
            
            $('.content-header').after(alertHtml);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                $('.alert').alert('close');
            }, 5000);
        }
        
        // Function to reset add form
        function resetAddForm() {
            $('#addAmenityForm')[0].reset();
            $('.custom-file-label').removeClass('selected').html('Choose file');
        }
    });
</script>
</body>
</html>