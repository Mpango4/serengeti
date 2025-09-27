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
                        <h1 class="m-0">Gallery Management</h1>
                    </div><!-- /.col -->
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="dashboard.html">Home</a></li>
                            <li class="breadcrumb-item active">Gallery</li>
                        </ol>
                    </div><!-- /.col -->
                </div><!-- /.row -->
            </div><!-- /.container-fluid -->
        </div>
        <!-- /.content-header -->

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Gallery Tools</h3>
                                <div class="card-tools">
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#uploadModal">
                                        <i class="fas fa-plus"></i> Upload Images
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-3 col-sm-6">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-info"><i class="fas fa-image"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Total Images</span>
                                                <span class="info-box-number" id="totalImages">0</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-success"><i class="fas fa-bed"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Room Photos</span>
                                                <span class="info-box-number" id="roomPhotos">0</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-warning"><i class="fas fa-utensils"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Dining Photos</span>
                                                <span class="info-box-number" id="diningPhotos">0</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-6">
                                        <div class="info-box">
                                            <span class="info-box-icon bg-primary"><i class="fas fa-spa"></i></span>
                                            <div class="info-box-content">
                                                <span class="info-box-text">Amenity Photos</span>
                                                <span class="info-box-number" id="amenityPhotos">0</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="mb-3">Filter Images</h5>
                                <div class="filter-buttons" id="categoryFilterButtons">
                                    <button class="btn btn-outline-primary active" data-filter="all">All Images</button>
                                    <!-- Category buttons will be loaded dynamically -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="gallery-category">
                            <h3>All Gallery Images</h3>
                            <p>Manage your hotel's image gallery. Drag and drop to reorder images.</p>
                        </div>
                    </div>
                </div>

                <div class="row" id="gallery-container">
                    <!-- Gallery items will be loaded dynamically -->
                </div>

                <div class="row">
                    <div class="col-12">
                        <nav aria-label="Gallery pagination">
                            <ul class="pagination justify-content-center" id="galleryPagination">
                                <!-- Pagination will be loaded dynamically -->
                            </ul>
                        </nav>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->

    <!-- Upload Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1" role="dialog" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadModalLabel">Upload Images</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="uploadForm" enctype="multipart/form-data">
                        <div class="upload-box" id="dropZone">
                            <div class="upload-icon">
                                <i class="fas fa-cloud-upload-alt"></i>
                            </div>
                            <h5>Drag & Drop to Upload</h5>
                            <p>or</p>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="galleryUpload" multiple accept="image/*" name="images[]">
                                <label class="custom-file-label" for="galleryUpload">Choose images</label>
                            </div>
                            <small class="form-text text-muted">Supported formats: JPG, PNG, GIF. Max file size: 5MB</small>
                        </div>
                        
                        <div class="image-preview" id="imagePreview"></div>
                        
                        <div class="form-group mt-3">
                            <label for="imageCategory">Category</label>
                            <select class="form-control" id="imageCategory" name="category_id">
                                <option value="">Select Category</option>
                                <!-- Categories will be loaded dynamically -->
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="imageTitle">Image Title</label>
                            <input type="text" class="form-control" id="imageTitle" name="title" placeholder="Enter a title for the image">
                        </div>
                        
                        <div class="form-group">
                            <label for="imageDescription">Description (Optional)</label>
                            <textarea class="form-control" id="imageDescription" name="description" rows="2" placeholder="Brief description of the image"></textarea>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="featuredUpload" name="is_featured" value="1">
                            <label class="form-check-label" for="featuredUpload">Feature this image on homepage</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="uploadButton">Upload Images</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editModalLabel">Edit Image</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="editForm">
                        <input type="hidden" id="editImageId" name="id">
                        <div class="form-group">
                            <label for="editImageTitle">Image Title</label>
                            <input type="text" class="form-control" id="editImageTitle" name="title">
                        </div>
                        <div class="form-group">
                            <label for="editImageCategory">Category</label>
                            <select class="form-control" id="editImageCategory" name="category_id">
                                <!-- Categories will be loaded dynamically -->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="editImageDescription">Description</label>
                            <textarea class="form-control" id="editImageDescription" name="description" rows="3"></textarea>
                        </div>
                        <div class="form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="editFeatured" name="is_featured" value="1">
                            <label class="form-check-label" for="editFeatured">Feature this image on homepage</label>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveEditButton">Save Changes</button>
                </div>
            </div>
        </div>
    </div>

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
<!-- Sortable JS -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.14.0/Sortable.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<style>
    .gallery-card {
        transition: transform 0.3s, box-shadow 0.3s;
        height: 100%;
    }
    
    .gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .gallery-img-container {
        position: relative;
        overflow: hidden;
        height: 200px;
    }
    
    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s;
    }
    
    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0,0,0,0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .gallery-img-container:hover .gallery-overlay {
        opacity: 1;
    }
    
    .gallery-img-container:hover .gallery-img {
        transform: scale(1.1);
    }
    
    .gallery-actions {
        display: flex;
        gap: 10px;
    }
    
    .upload-box {
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        transition: border-color 0.3s;
    }
    
    .upload-box:hover {
        border-color: #007bff;
    }
    
    .upload-icon {
        font-size: 3rem;
        color: #6c757d;
        margin-bottom: 1rem;
    }
    
    .image-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 1rem;
    }
    
    .preview-item {
        position: relative;
        width: 100px;
        height: 100px;
        border-radius: 4px;
        overflow: hidden;
    }
    
    .preview-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .preview-remove {
        position: absolute;
        top: 5px;
        right: 5px;
        background: #dc3545;
        color: white;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12px;
    }
    
    .category-badge {
        background: #f8f9fa;
        color: #6c757d;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
        margin-left: 8px;
    }
    
    .sortable-ghost {
        opacity: 0.5;
    }
</style>

<script>
    // Gallery management class
    class GalleryManager {
        constructor() {
            this.currentPage = 1;
            this.itemsPerPage = 12;
            this.totalItems = 0;
            this.currentFilter = 'all';
            this.images = [];
            this.categories = [];
            this.stats = {
                total: 0,
                rooms: 0,
                dining: 0,
                amenities: 0,
                events: 0,
                exterior: 0
            };

            this.initializeEventListeners();
            this.loadCategories();
            this.loadGalleryData();
        }

        initializeEventListeners() {
            // File input change
            $('#galleryUpload').on('change', (e) => this.handleFileSelect(e));
            
            // Remove preview image
            $(document).on('click', '.preview-remove', (e) => this.removePreview(e));
            
            // Upload button
            $('#uploadButton').on('click', () => this.handleUpload());
            
            // Featured toggle
            $(document).on('change', '.featured-toggle', (e) => this.toggleFeatured(e));
            
            // Delete image
            $(document).on('click', '.delete-image', (e) => this.deleteImage(e));
            
            // Edit image
            $(document).on('click', '.edit-image', (e) => this.showEditModal(e));
            
            // Save edit
            $('#saveEditButton').on('click', () => this.saveEdit());
            
            // View image
            $(document).on('click', '.view-image', (e) => this.viewImage(e));
            
            // Drag and drop
            this.initializeDragDrop();
            
            // Initialize toastr
            toastr.options = {
                closeButton: true,
                progressBar: true,
                positionClass: "toast-top-right",
                timeOut: 3000
            };
        }

        async loadCategories() {
            try {
                const response = await fetch('/admin/ajax/gallery_api.php?action=get_categories');
                const data = await response.json();
                
                if (data.success) {
                    this.categories = data.data;
                    
                    // Update category dropdown in upload modal
                    const dropdown = $('#imageCategory');
                    dropdown.empty();
                    dropdown.append('<option value="">Select Category</option>');
                    
                    // Update edit modal dropdown
                    const editDropdown = $('#editImageCategory');
                    editDropdown.empty();
                    
                    data.data.forEach(category => {
                        dropdown.append(`<option value="${category.id}">${category.name}</option>`);
                        editDropdown.append(`<option value="${category.id}">${category.name}</option>`);
                    });

                    // Update filter buttons
                    const filterButtons = $('#categoryFilterButtons');
                    filterButtons.empty();
                    
                    // Add "All" button
                    filterButtons.append('<button class="btn btn-outline-primary active" data-filter="all">All Images</button>');
                    
                    // Add category buttons
                    data.data.forEach(category => {
                        filterButtons.append(`<button class="btn btn-outline-primary" data-filter="${category.id}">${category.name}</button>`);
                    });
                    
                    // Add filter button event listeners
                    $('.filter-buttons button').on('click', (e) => this.filterGallery(e));
                }
            } catch (error) {
                console.error('Error loading categories:', error);
                toastr.error('Failed to load categories');
            }
        }

        async loadGalleryData() {
            try {
                const response = await fetch('/admin/ajax/gallery_api.php?action=read');
                const data = await response.json();
                
                if (data.success) {
                    this.images = data.data;
                    this.calculateStats();
                    this.updateStats();
                    this.renderGallery();
                    this.updatePagination();
                } else {
                    toastr.error('Failed to load gallery data');
                }
            } catch (error) {
                console.error('Error loading gallery data:', error);
                toastr.error('Failed to load gallery data');
            }
        }

        calculateStats() {
            this.stats = {
                total: this.images.length,
                rooms: this.images.filter(img => img.category_name === 'Rooms & Suites').length,
                dining: this.images.filter(img => img.category_name === 'Dining & Restaurant').length,
                amenities: this.images.filter(img => img.category_name === 'Amenities').length,
                events: this.images.filter(img => img.category_name === 'Events & Functions').length,
                exterior: this.images.filter(img => img.category_name === 'Hotel Exterior').length
            };
        }

        updateStats() {
            $('#totalImages').text(this.stats.total);
            $('#roomPhotos').text(this.stats.rooms);
            $('#diningPhotos').text(this.stats.dining);
            $('#amenityPhotos').text(this.stats.amenities);
        }

        renderGallery() {
            const container = $('#gallery-container');
            container.empty();

            // Filter images based on current filter
            let filteredImages = this.images;
            if (this.currentFilter !== 'all') {
                filteredImages = this.images.filter(img => img.category_id == this.currentFilter);
            }

            this.totalItems = filteredImages.length;
            const startIndex = (this.currentPage - 1) * this.itemsPerPage;
            const endIndex = Math.min(startIndex + this.itemsPerPage, this.totalItems);
            const visibleImages = filteredImages.slice(startIndex, endIndex);

            if (visibleImages.length === 0) {
                container.html('<div class="col-12 text-center py-5"><i class="fas fa-image fa-3x mb-3 text-muted"></i><p>No images found</p></div>');
                return;
            }

            visibleImages.forEach(image => {
                container.append(this.createGalleryItem(image));
            });

            // Initialize sortable after rendering
            this.initializeSortable();
        }

        createGalleryItem(image) {
            return `
                <div class="col-md-4 col-lg-3 mb-4 gallery-item" data-id="${image.id}">
                    <div class="card gallery-card">
                        <div class="gallery-img-container">
                            <img src="/admin/ajax/${image.image_path}" class="gallery-img" alt="${image.title}">
                            <div class="gallery-overlay">
                                <div class="gallery-actions">
                                    <button class="btn btn-sm btn-light view-image" data-url="/admin/ajax/${image.image_path}">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-info edit-image" data-id="${image.id}">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger delete-image" data-id="${image.id}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title">${image.title} 
                                <span class="category-badge">${image.category_name}</span>
                            </h6>
                            <p class="card-text text-muted small">
                                Uploaded: ${new Date(image.created_at).toLocaleDateString()}
                            </p>
                            <div class="form-check">
                                <input class="form-check-input featured-toggle" type="checkbox" 
                                    id="featured${image.id}" ${image.is_featured == 1 ? 'checked' : ''}
                                    data-id="${image.id}">
                                <label class="form-check-label" for="featured${image.id}">
                                    Featured on homepage
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }

        handleFileSelect(event) {
            const files = event.target.files;
            let fileName = 'Choose images';
            if (files.length > 0) {
                if (files.length === 1) {
                    fileName = files[0].name;
                } else {
                    fileName = `${files.length} files selected`;
                }
            }
            $(event.target).next('.custom-file-label').addClass("selected").html(fileName);
            
            if (files && files.length > 0) {
                $('#imagePreview').empty();
                Array.from(files).forEach((file, index) => {
                    if (file.size > 5 * 1024 * 1024) { // 5MB limit
                        toastr.warning(`File ${file.name} exceeds 5MB size limit`);
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        $('#imagePreview').append(`
                            <div class="preview-item">
                                <img src="${e.target.result}" class="preview-img" alt="Preview">
                                <div class="preview-remove" data-index="${index}">&times;</div>
                            </div>
                        `);
                    };
                    reader.readAsDataURL(file);
                });
            }
        }

        removePreview(event) {
            $(event.target).closest('.preview-item').remove();
        }

        async handleUpload() {
            const formData = new FormData($('#uploadForm')[0]);
            formData.append('action', 'create');
            
            // Validate form
            if (!$('#imageCategory').val()) {
                toastr.error('Please select a category');
                return;
            }
            
            if (!$('#imageTitle').val()) {
                toastr.error('Please enter a title');
                return;
            }
            
            if ($('#galleryUpload')[0].files.length === 0) {
                toastr.error('Please select at least one image');
                return;
            }

            $('#uploadButton').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Uploading...');

            try {
                const response = await fetch('/admin/ajax/gallery_api.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    toastr.success('Images uploaded successfully');
                    $('#uploadModal').modal('hide');
                    $('#uploadForm')[0].reset();
                    $('#imagePreview').empty();
                    $('.custom-file-label').html('Choose images');
                    this.loadGalleryData();
                } else {
                    toastr.error(data.error || 'Failed to upload images');
                }
            } catch (error) {
                console.error('Error uploading images:', error);
                toastr.error('Failed to upload images');
            } finally {
                $('#uploadButton').prop('disabled', false).html('Upload Images');
            }
        }

        async toggleFeatured(event) {
            const checkbox = $(event.target);
            const imageId = checkbox.data('id');
            const featured = checkbox.prop('checked');

            try {
                const formData = new FormData();
                formData.append('action', 'update');
                formData.append('id', imageId);
                formData.append('is_featured', featured ? '1' : '0');

                const response = await fetch('/admin/ajax/gallery_api.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (!data.success) {
                    toastr.error(data.error || 'Failed to update featured status');
                    checkbox.prop('checked', !featured);
                } else {
                    toastr.success('Featured status updated');
                }
            } catch (error) {
                console.error('Error toggling featured status:', error);
                toastr.error('Failed to update featured status');
                checkbox.prop('checked', !featured);
            }
        }

        async deleteImage(event) {
            const button = $(event.target).closest('.delete-image');
            const imageId = button.data('id');
            
            if (!confirm('Are you sure you want to delete this image? This action cannot be undone.')) {
                return;
            }

            try {
                const formData = new FormData();
                formData.append('action', 'delete');
                formData.append('id', imageId);

                const response = await fetch('/admin/ajax/gallery_api.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    toastr.success('Image deleted successfully');
                    this.loadGalleryData();
                } else {
                    toastr.error(data.error || 'Failed to delete image');
                }
            } catch (error) {
                console.error('Error deleting image:', error);
                toastr.error('Failed to delete image');
            }
        }

        async showEditModal(event) {
            const button = $(event.target).closest('.edit-image');
            const imageId = button.data('id');
            
            try {
                const response = await fetch(`/admin/ajax/gallery_api.php?action=read&id=${imageId}`);
                const data = await response.json();
                
                if (data.success) {
                    const image = data.data;
                    $('#editImageId').val(image.id);
                    $('#editImageTitle').val(image.title);
                    $('#editImageDescription').val(image.description);
                    $('#editImageCategory').val(image.category_id);
                    $('#editFeatured').prop('checked', image.is_featured == 1);
                    
                    $('#editModal').modal('show');
                } else {
                    toastr.error('Failed to load image details');
                }
            } catch (error) {
                console.error('Error loading image details:', error);
                toastr.error('Failed to load image details');
            }
        }

        async saveEdit() {
            const formData = new FormData($('#editForm')[0]);
            formData.append('action', 'update');
            
            $('#saveEditButton').prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');

            try {
                const response = await fetch('/admin/ajax/gallery_api.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.success) {
                    toastr.success('Image updated successfully');
                    $('#editModal').modal('hide');
                    this.loadGalleryData();
                } else {
                    toastr.error(data.error || 'Failed to update image');
                }
            } catch (error) {
                console.error('Error updating image:', error);
                toastr.error('Failed to update image');
            } finally {
                $('#saveEditButton').prop('disabled', false).html('Save Changes');
            }
        }

        viewImage(event) {
            const button = $(event.target).closest('.view-image');
            const imageUrl = button.data('url');
            window.open(imageUrl, '_blank');
        }

        filterGallery(event) {
            const filter = $(event.target).data('filter');
            this.currentFilter = filter;
            
            $('.filter-buttons button').removeClass('active');
            $(event.target).addClass('active');
            
            this.currentPage = 1;
            this.renderGallery();
            this.updatePagination();
        }

        updatePagination() {
            const totalPages = Math.ceil(this.totalItems / this.itemsPerPage);
            const pagination = $('#galleryPagination');
            pagination.empty();

            if (totalPages <= 1) {
                return;
            }

            // Previous button
            pagination.append(`
                <li class="page-item ${this.currentPage === 1 ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${this.currentPage - 1}">Previous</a>
                </li>
            `);

            // Page numbers
            const startPage = Math.max(1, this.currentPage - 2);
            const endPage = Math.min(totalPages, startPage + 4);
            
            for (let i = startPage; i <= endPage; i++) {
                pagination.append(`
                    <li class="page-item ${i === this.currentPage ? 'active' : ''}">
                        <a class="page-link" href="#" data-page="${i}">${i}</a>
                    </li>
                `);
            }

            // Next button
            pagination.append(`
                <li class="page-item ${this.currentPage === totalPages ? 'disabled' : ''}">
                    <a class="page-link" href="#" data-page="${this.currentPage + 1}">Next</a>
                </li>
            `);

            // Add click handlers
            $('.page-link').on('click', (e) => {
                e.preventDefault();
                const newPage = parseInt($(e.target).data('page'));
                if (newPage && newPage !== this.currentPage && newPage > 0 && newPage <= totalPages) {
                    this.currentPage = newPage;
                    this.renderGallery();
                    this.updatePagination();
                }
            });
        }

        initializeDragDrop() {
            const dropZone = document.getElementById('dropZone');
            
            dropZone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropZone.style.borderColor = '#007bff';
                dropZone.style.backgroundColor = 'rgba(0, 123, 255, 0.1)';
            });
            
            dropZone.addEventListener('dragleave', () => {
                dropZone.style.borderColor = '#dee2e6';
                dropZone.style.backgroundColor = '';
            });
            
            dropZone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropZone.style.borderColor = '#dee2e6';
                dropZone.style.backgroundColor = '';
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    $('#galleryUpload').prop('files', files);
                    $('#galleryUpload').trigger('change');
                }
            });
        }

        initializeSortable() {
            const galleryContainer = document.getElementById('gallery-container');
            if (galleryContainer) {
                new Sortable(galleryContainer, {
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    onEnd: async (evt) => {
                        const imageId = $(evt.item).data('id');
                        const newPosition = evt.newIndex;
                        
                        try {
                            const formData = new FormData();
                            formData.append('action', 'update');
                            formData.append('id', imageId);
                            formData.append('sort_order', newPosition);

                            const response = await fetch('/admin/ajax/gallery_api.php', {
                                method: 'POST',
                                body: formData
                            });
                            const data = await response.json();

                            if (!data.success) {
                                toastr.error('Failed to update image order');
                                this.loadGalleryData();
                            }
                        } catch (error) {
                            console.error('Error updating image order:', error);
                            toastr.error('Failed to update image order');
                            this.loadGalleryData();
                        }
                    }
                });
            }
        }
    }

    // Initialize Gallery Manager when document is ready
    $(document).ready(function() {
        // Initialize gallery manager
        window.galleryManager = new GalleryManager();
        
        // Reset form when modal is closed
        $('#uploadModal').on('hidden.bs.modal', function () {
            $('#uploadForm')[0].reset();
            $('#imagePreview').empty();
            $('.custom-file-label').html('Choose images');
        });
    });
</script>
</body>
</html>