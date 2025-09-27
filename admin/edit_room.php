<?php
// edit_room.php
include("includes/db.php");
include("includes/nav.php");
include("includes/sidebar.php");

// Get room ID from URL
$room_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Edit Room</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                        <li class="breadcrumb-item"><a href="/rooms/list">Room Management</a></li>
                        <li class="breadcrumb-item"><a href="/room/edit?id=<?php echo $room_id; ?>">View Room</a></li>
                        <li class="breadcrumb-item active">Edit Room</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title" id="editRoomTitle">Edit Room</h3>
                            <div class="card-tools">
                                <a href="/rooms/list" class="btn btn-secondary mr-2">
                                    <i class="fas fa-arrow-left"></i> Back to Rooms
                                </a>
                                <a href="/room/view?id=<?php echo $room_id; ?>" class="btn btn-info">
                                    <i class="fas fa-eye"></i> View Room
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="loadingIndicator" class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <p class="mt-2">Loading room details...</p>
                            </div>
                            <div id="editRoomFormContainer" class="d-none">
                                <form id="editRoomForm">
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="editRoomNumber">Room Number*</label>
                                            <input type="text" class="form-control" id="editRoomNumber" name="room_number" required>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label for="editRoomName">Room Name*</label>
                                            <input type="text" class="form-control" id="editRoomName" name="name" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label for="editRoomType">Room Type*</label>
                                            <select class="form-control" id="editRoomType" name="room_type" required>
                                                <option value="Standard">Standard</option>
                                                <option value="Deluxe">Deluxe</option>
                                                <option value="Suite">Suite</option>
                                                <option value="Presidential">Presidential</option>
                                                <option value="Family">Family</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="editRoomPrice">Price per Night ($)*</label>
                                            <input type="number" step="0.01" class="form-control" id="editRoomPrice" name="price_per_night" required>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="editRoomCapacity">Capacity*</label>
                                            <input type="number" class="form-control" id="editRoomCapacity" name="capacity" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-12">
                                            <label for="editRoomStatus">Status*</label>
                                            <select class="form-control" id="editRoomStatus" name="status" required>
                                                <option value="Available">Available</option>
                                                <option value="Booked">Booked</option>
                                                <option value="Maintenance">Maintenance</option>
                                                <option value="Unavailable">Unavailable</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="editRoomDescription">Description*</label>
                                        <textarea class="form-control" id="editRoomDescription" name="description" rows="3" required></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>Features & Amenities</label>
                                        <div id="editAmenitiesContainer" class="row">
                                            <!-- Amenities will be loaded dynamically -->
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Room Images</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" id="editRoomImages" name="images[]" multiple accept="image/*">
                                            <label class="custom-file-label" for="editRoomImages">Choose new images</label>
                                        </div>
                                        <small class="form-text text-muted">You can select multiple images to add</small>
                                        <div id="editImagePreview" class="row mt-3">
                                            <!-- Existing and new images will be shown here -->
                                        </div>
                                    </div>
                                    <input type="hidden" id="editRoomId" name="id">
                                </form>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="button" class="btn btn-secondary" onclick="window.location.href='rooms/list'">Cancel</button>
                            <button type="button" class="btn btn-primary" id="updateRoom">Update Room</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<footer class="main-footer">
    <strong>Copyright &copy; 2023 <a href="#">Luxury Haven Hotel</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
        <b>Version</b> 1.0.0
    </div>
</footer>

<!-- JavaScript libraries -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function() {
    const roomId = <?php echo $room_id; ?>;
    if (roomId > 0) {
        loadRoomForEditing(roomId);
        loadAmenities();
    } else {
        $('#loadingIndicator').html(`
            <div class="alert alert-danger">
                Invalid room ID. Please go back to the <a href="/rooms/list">room management page</a>.
            </div>
        `);
    }
    
    // Update custom file input label and show preview for new images
    $('#editRoomImages').on('change', function() {
        let fileNames = Array.from(this.files).map(f => f.name).join(', ');
        $(this).next('.custom-file-label').addClass("selected").html(fileNames);
        
        // Preview new images
        if (this.files && this.files.length > 0) {
            const previewContainer = $('#editImagePreview');
            
            Array.from(this.files).forEach(file => {
                const reader = new FileReader();
                const div = $('<div class="col-3 mb-2">');
                const img = $('<img class="img-fluid mb-2">');
                
                reader.onload = function(e) {
                    img.attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
                
                div.append(img);
                div.append(`<p class="mb-0 text-muted small">${file.name} (new)</p>`);
                previewContainer.append(div);
            });
        }
    });

    // Form submission handling
    $('#updateRoom').click(function() {
        // Basic form validation
        const form = $('#editRoomForm')[0];
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);
        
        // Set the action
        formData.append('action', 'update');
        
        // Add checked amenities
        const amenities = [];
        $('input[name="amenities[]"]:checked').each(function() {
            amenities.push($(this).val());
        });
        formData.append('amenities', JSON.stringify(amenities));

        // Handle file inputs
        const fileInput = $('#editRoomImages')[0];
        if (fileInput.files.length > 0) {
            for (let i = 0; i < fileInput.files.length; i++) {
                formData.append('images[]', fileInput.files[i]);
            }
        }

        $.ajax({
            url: '/admin/ajax/room_api.php',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    alert(response.message || 'Room updated successfully!');
                    window.location.href = '/room/view?id=' + roomId;
                } else {
                    alert('Error: ' + (response.error || 'Failed to update room'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Update room error:', xhr.responseText);
                alert('Error updating room: ' + error);
            }
        });
    });
});

function loadRoomForEditing(id) {
    $.ajax({
        url: '/admin/ajax/room_api.php',
        type: 'GET',
        data: { 
            action: 'read',
            id: id
        },
        success: function(response) {
            if (response.success) {
                const room = response.data;
                populateEditForm(room);
            } else {
                $('#loadingIndicator').html(`
                    <div class="alert alert-danger">
                        Error loading room details: ${response.error || 'Unknown error'}
                    </div>
                    <a href="/rooms/list" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Rooms
                    </a>
                `);
            }
        },
        error: function(xhr, status, error) {
            $('#loadingIndicator').html(`
                <div class="alert alert-danger">
                    Error loading room details: ${error}
                </div>
                <a href="/rooms/list" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Rooms
                </a>
            `);
        }
    });
}

function populateEditForm(room) {
    // Fill form fields
    $('#editRoomNumber').val(room.room_number);
    $('#editRoomName').val(room.name);
    $('#editRoomType').val(room.room_type);
    $('#editRoomPrice').val(room.price_per_night);
    $('#editRoomCapacity').val(room.capacity);
    $('#editRoomStatus').val(room.status);
    $('#editRoomDescription').val(room.description);
    $('#editRoomId').val(room.id);
    
    // Show existing images
    if (room.images && room.images.length > 0) {
       const imagePreview = room.images.map(img => `
    <div class="col-3 mb-2">
        <img src="${img.path}" class="img-fluid mb-2">
        <button type="button" class="btn btn-sm btn-danger" onclick="deleteImage(${room.id}, '${img.path}')">
            <i class="fas fa-trash"></i> Remove
        </button>
    </div>
`).join('');
$('#editImagePreview').html(imagePreview);

    } else {
        $('#editImagePreview').empty();
    }
    
    // Update page title and header
    $('#editRoomTitle').text(`Edit Room - ${room.name}`);
    document.title = `Edit Room - ${room.name} | Luxury Haven Hotel`;
    
    // Show form
    $('#editRoomFormContainer').removeClass('d-none');
    $('#loadingIndicator').addClass('d-none');
}

function loadAmenities() {
    $.ajax({
        url: '/admin/ajax/amenities_api.php',
        type: 'GET',
        data: { action: 'read' },
        success: function(response) {
            if (response.success) {
                const amenities = response.data;
                const container = $('#editAmenitiesContainer');
                container.empty();
                
                // Group amenities into columns (3 columns)
                const columns = [[], [], []];
                amenities.forEach((amenity, index) => {
                    columns[index % 3].push(amenity);
                });
                
                // Create columns
                columns.forEach(column => {
                    const colHtml = $('<div class="col-md-4"></div>');
                    column.forEach(amenity => {
                        colHtml.append(`
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="amenities[]" 
                                       value="${amenity.id}" id="editAmenity${amenity.id}">
                                <label class="form-check-label" for="editAmenity${amenity.id}">
                                    ${amenity.name}
                                </label>
                            </div>
                        `);
                    });
                    container.append(colHtml);
                });
                
                // Check amenities if room is already loaded
                if (window.roomData) {
                    Object.keys(window.roomData.amenities).forEach(amenityId => {
                        $(`input[name="amenities[]"][value="${amenityId}"]`).prop('checked', true);
                    });
                }
            }
        }
    });
}

function deleteImage(roomId, imagePath) {
    if (confirm('Are you sure you want to delete this image?')) {
        $.ajax({
            url: '/admin/ajax/room_api.php',
            type: 'POST',
            data: {
                action: 'update',
                id: roomId,
                delete_images: [imagePath]
            },
            success: function(response) {
                if (response.success) {
                    // Remove the image from the preview
                   $(`#editImagePreview img[src="${imagePath}"]`).parent().remove();

                    alert('Image deleted successfully');
                } else {
                    alert('Error: ' + response.error);
                }
            }
        });
    }
}
</script>
</body>
</html>