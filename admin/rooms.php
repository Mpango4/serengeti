<?php
// room_management.php
include("includes/db.php");
include("includes/nav.php");
include("includes/sidebar.php");
?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Room Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="/dashboard">Home</a></li>
                        <li class="breadcrumb-item active">Room Management</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Room Management Tools</h3>
                            <div class="card-tools">
                                <a href="/room/add" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Add New Room
                                </a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info"><i class="fas fa-bed"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total Rooms</span>
                                            <span class="info-box-number" id="totalRooms">42</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-success"><i class="fas fa-check-circle"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Available</span>
                                            <span class="info-box-number" id="availableRooms">28</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-warning"><i class="fas fa-tools"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Maintenance</span>
                                            <span class="info-box-number" id="maintenanceRooms">5</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-danger"><i class="fas fa-ban"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Unavailable</span>
                                            <span class="info-box-number" id="unavailableRooms">9</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Rooms</h3>
                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 200px;">
                                    <input type="text" name="table_search" class="form-control float-right" placeholder="Search rooms...">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-default">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div id="loadingIndicator" class="text-center d-none">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="sr-only">Loading...</span>
                                </div>
                                <p class="mt-2">Loading rooms...</p>
                            </div>
                            <div class="row" id="roomsContainer">
                                <!-- Room cards will be dynamically loaded here -->
                            </div>
                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer clearfix">
                            <ul class="pagination pagination-sm m-0 float-right">
                                <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                                <li class="page-item"><a class="page-link" href="#">1</a></li>
                                <li class="page-item"><a class="page-link" href="#">2</a></li>
                                <li class="page-item"><a class="page-link" href="#">3</a></li>
                                <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div><!-- /.container-fluid -->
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
// JavaScript for room management functionality
$(document).ready(function() {
    loadRooms();
    
    // Search functionality
    $('input[name="table_search"]').on('keyup', function() {
        const searchTerm = $(this).val().toLowerCase();
        $('.room-card').each(function() {
            const roomText = $(this).text().toLowerCase();
            $(this).closest('.col-md-4').toggle(roomText.includes(searchTerm));
        });
    });
});

let rooms = [];

function loadRooms() {
    const loadingIndicator = $('#loadingIndicator');
    const container = $('#roomsContainer');
    
    loadingIndicator.removeClass('d-none');
    container.hide();
    
    $.ajax({
        url: '/admin/ajax/room_api.php',
        type: 'GET',
        data: { action: 'read' },
        success: function(response) {
            if (response.success) {
                rooms = response.data;
                updateRoomStats();
                renderRooms();
            } else {
                alert('Failed to load rooms: ' + response.error);
            }
        },
        error: function(xhr, status, error) {
            alert('Error loading rooms: ' + error);
            console.error('Load rooms error:', xhr.responseText);
        },
        complete: function() {
            loadingIndicator.addClass('d-none');
            container.show();
        }
    });
}

function updateRoomStats() {
    $.ajax({
        url: '/admin/ajax/room_api.php',
        type: 'GET',
        data: { action: 'get_stats' },
        success: function(response) {
            if (response.success) {
                const stats = response.data;
                $('#totalRooms').text(stats.total);
                $('#availableRooms').text(stats.available);
                $('#maintenanceRooms').text(stats.maintenance);
                $('#unavailableRooms').text(stats.unavailable);
            }
        }
    });
}

function renderRooms() {
    const container = $('#roomsContainer');
    container.empty();

    rooms.forEach(room => {
        const amenitiesHtml = room.amenities && room.amenities.length > 0 ? 
            `<div class="mb-3">
                ${room.amenities.map(amenity => 
                    `<span class="amenity-icon mr-2" title="${amenity.name}">
                        <i class="fas ${amenity.icon}"></i>
                    </span>`
                ).join('')}
            </div>` : '';

        const roomCard = `
            <div class="col-md-4">
                <div class="card room-card">
                    <img src="${room.primary_image || 'https://via.placeholder.com/300x200'}" class="card-img-top room-thumb" alt="${room.name}">
                    <div class="card-body">
                        <h5 class="card-title">${room.name}
                            <span class="badge room-status-badge bg-${getStatusColor(room.status)} float-right">${room.status}</span>
                        </h5>
                        <p class="card-text">${room.description}</p>
                        <div class="mb-2">
                            <span class="text-primary font-weight-bold">$${parseFloat(room.price_per_night).toFixed(2)}</span> / night
                        </div>
                        ${amenitiesHtml}
                        <div class="d-flex justify-content-between">
                            <a href="/room/view?id=${room.id}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="/room/edit?id=${room.id}" class="btn btn-sm btn-primary">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <button class="btn btn-sm btn-danger" onclick="deleteRoom(${room.id})">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        container.append(roomCard);
    });
}

function getStatusColor(status) {
    switch(status) {
        case 'Available': return 'success';
        case 'Booked': return 'danger';
        case 'Maintenance': return 'warning';
        default: return 'secondary';
    }
}

function deleteRoom(id) {
    if (confirm('Are you sure you want to delete this room?')) {
        $.ajax({
            url: '/admin/ajax/room_api.php',
            type: 'POST',
            data: {
                action: 'delete',
                id: id
            },
            success: function(response) {
                if (response.success) {
                    loadRooms();
                    alert(response.message);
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