<?php
// view_room.php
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
                    <h1 class="m-0">Room Details</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                        <li class="breadcrumb-item"><a href="/rooms/list">Room Management</a></li>
                        <li class="breadcrumb-item active">Room Details</li>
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
                            <h3 class="card-title" id="roomTitle">Room Information</h3>
                            <div class="card-tools">
                                <a href="/rooms/list" class="btn btn-secondary mr-2">
                                    <i class="fas fa-arrow-left"></i> Back to Rooms
                                </a>
                                <a href="/room/edit?id=<?php echo $room_id; ?>" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> Edit Room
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
                            <div id="roomDetails" class="d-none">
                                <!-- Room details will be loaded here -->
                            </div>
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
        loadRoomDetails(roomId);
    } else {
        $('#loadingIndicator').html(`
            <div class="alert alert-danger">
                Invalid room ID. Please go back to the <a href="room_management.php">room management page</a>.
            </div>
        `);
    }
});

function loadRoomDetails(id) {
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
                renderRoomDetails(room);
            } else {
                $('#loadingIndicator').html(`
                    <div class="alert alert-danger">
                        Error loading room details: ${response.error || 'Unknown error'}
                    </div>
                    <a href="room_management.php" class="btn btn-secondary">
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
                <a href="room_management.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Rooms
                </a>
            `);
        }
    });
}

function renderRoomDetails(room) {
    const amenitiesHtml = room.amenities && Object.keys(room.amenities).length > 0 ? 
        Object.entries(room.amenities).map(([id, amenity]) => 
            `<span class="badge badge-info mr-2 mb-2">
                <i class="fas ${amenity.icon}"></i> ${amenity.name}
            </span>`
        ).join('') : 'None';
        
    const imagesHtml = room.images && room.images.length > 0 ? 
        `<div class="row mt-3">
            ${room.images.map(img => `
                <div class="col-3 mb-2">
                    <img src="${img.path}" class="img-fluid rounded" alt="${room.name}">
                </div>
            `).join('')}
        </div>` : '<p>No images available</p>';
        
    const content = `
        <div class="row">
            <div class="col-md-6">
                <div id="roomImageCarousel" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        ${room.images && room.images.length > 0 ? 
                            room.images.map((img, index) => `
                                <div class="carousel-item ${index === 0 ? 'active' : ''}">
                                    <img src="${img.path}" class="d-block w-100 rounded" alt="${room.name}">
                                </div>
                            `).join('') : 
                            `<div class="carousel-item active">
                                <img src="https://via.placeholder.com/500x300?text=No+Image" class="d-block w-100 rounded" alt="${room.name}">
                            </div>`}
                    </div>
                    ${room.images && room.images.length > 1 ? `
                        <a class="carousel-control-prev" href="#roomImageCarousel" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="sr-only">Previous</span>
                        </a>
                        <a class="carousel-control-next" href="#roomImageCarousel" role="button" data-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="sr-only">Next</span>
                        </a>
                    ` : ''}
                </div>
            </div>
            <div class="col-md-6">
                <table class="table table-striped">
                    <tr><th>Room Number:</th><td>${room.room_number}</td></tr>
                    <tr><th>Name:</th><td>${room.name}</td></tr>
                    <tr><th>Type:</th><td>${room.room_type}</td></tr>
                    <tr><th>Price:</th><td>$${parseFloat(room.price_per_night).toFixed(2)} / night</td></tr>
                    <tr><th>Capacity:</th><td>${room.capacity} person(s)</td></tr>
                    <tr><th>Status:</th><td><span class="badge bg-${getStatusColor(room.status)}">${room.status}</span></td></tr>
                    <tr><th>Amenities:</th><td>${amenitiesHtml}</td></tr>
                </table>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12">
                <h5>Description</h5>
                <p>${room.description}</p>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-12">
                <h5>Room Images</h5>
                ${imagesHtml}
            </div>
        </div>
    `;
    
    $('#roomDetails').html(content);
    $('#roomDetails').removeClass('d-none');
    $('#loadingIndicator').addClass('d-none');
    
    // Update page title and header
    $('#roomTitle').text(`Room Details - ${room.name}`);
    document.title = `Room Details - ${room.name} | Luxury Haven Hotel`;
}

function getStatusColor(status) {
    switch(status) {
        case 'Available': return 'success';
        case 'Booked': return 'danger';
        case 'Maintenance': return 'warning';
        default: return 'secondary';
    }
}
</script>
</body>
</html>