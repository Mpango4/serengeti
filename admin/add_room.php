

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Add New Room</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                        <li class="breadcrumb-item"><a href="/rooms/list">Room Management</a></li>
                        <li class="breadcrumb-item active">Add New Room</li>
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
                            <h3 class="card-title">Room Information</h3>
                            <div class="card-tools">
                                <a href="/rooms/list" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Back to Rooms
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <form id="addRoomForm">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="roomNumber">Room Number*</label>
                                        <input type="text" class="form-control" id="roomNumber" name="room_number" required>
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="roomName">Room Name*</label>
                                        <input type="text" class="form-control" id="roomName" name="name" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="roomType">Room Type*</label>
                                        <select class="form-control" id="roomType" name="room_type" required>
                                            <option value="Standard">Standard</option>
                                            <option value="Deluxe">Deluxe</option>
                                            <option value="Suite">Suite</option>
                                            <option value="Presidential">Presidential</option>
                                            <option value="Family">Family</option>
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="roomPrice">Price per Night ($)*</label>
                                        <input type="number" step="0.01" class="form-control" id="roomPrice" name="price_per_night" required>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="roomCapacity">Capacity*</label>
                                        <input type="number" class="form-control" id="roomCapacity" name="capacity" required>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-12">
                                        <label for="roomStatus">Status*</label>
                                        <select class="form-control" id="roomStatus" name="status" required>
                                            <option value="Available">Available</option>
                                            <option value="Booked">Booked</option>
                                            <option value="Maintenance">Maintenance</option>
                                            <option value="Unavailable">Unavailable</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="roomDescription">Description*</label>
                                    <textarea class="form-control" id="roomDescription" name="description" rows="3" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Features & Amenities</label>
                                    <div id="amenitiesContainer" class="row">
                                        <!-- Amenities will be loaded dynamically -->
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Room Images</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="roomImages" name="images[]" multiple accept="image/*">
                                        <label class="custom-file-label" for="roomImages">Choose images</label>
                                    </div>
                                    <small class="form-text text-muted">You can select multiple images</small>
                                    <div id="imagePreview" class="row mt-3">
                                        <!-- New images preview will be shown here -->
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="card-footer">
                            <button type="button" class="btn btn-secondary" onclick="window.location.href='/rooms/list'">Cancel</button>
                            <button type="button" class="btn btn-primary" id="saveRoom">Save Room</button>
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
    loadAmenities();
    
    // Update custom file input label and show preview
    $('#roomImages').on('change', function() {
        let fileNames = Array.from(this.files).map(f => f.name).join(', ');
        $(this).next('.custom-file-label').addClass("selected").html(fileNames);
        
        // Preview new images
        if (this.files && this.files.length > 0) {
            const previewContainer = $('#imagePreview');
            previewContainer.empty();
            
            Array.from(this.files).forEach(file => {
                const reader = new FileReader();
                const div = $('<div class="col-3 mb-2">');
                const img = $('<img class="img-fluid mb-2">');
                
                reader.onload = function(e) {
                    img.attr('src', e.target.result);
                };
                reader.readAsDataURL(file);
                
                div.append(img);
                div.append(`<p class="mb-0 text-muted small">${file.name}</p>`);
                previewContainer.append(div);
            });
        }
    });

    // Form submission handling
    $('#saveRoom').click(function() {
        // Basic form validation
        const form = $('#addRoomForm')[0];
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);
        
        // Set the action
        formData.append('action', 'create');
        
        // Add checked amenities
        const amenities = [];
        $('input[name="amenities[]"]:checked').each(function() {
            amenities.push($(this).val());
        });
        formData.append('amenities', JSON.stringify(amenities));

        // Handle file inputs
        const fileInput = $('#roomImages')[0];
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
                    alert(response.message || 'Room saved successfully!');
                    window.location.href = '/rooms/list';
                } else {
                    alert('Error: ' + (response.error || 'Failed to save room'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Save room error:', xhr.responseText);
                alert('Error saving room: ' + error);
            }
        });
    });
});

function loadAmenities() {
    $.ajax({
        url: '/admin/ajax/amenities_api.php',
        type: 'GET',
        data: { action: 'read' },
        success: function(response) {
            if (response.success) {
                const amenities = response.data;
                const container = $('#amenitiesContainer');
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
                                       value="${amenity.id}" id="amenity${amenity.id}">
                                <label class="form-check-label" for="amenity${amenity.id}">
                                    ${amenity.name}
                                </label>
                            </div>
                        `);
                    });
                    container.append(colHtml);
                });
            }
        }
    });
}
</script>
</body>
</html>