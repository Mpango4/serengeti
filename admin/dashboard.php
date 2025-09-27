<?php include("includes/db.php"); ?>
<?php include("includes/nav.php"); ?>
<?php include("includes/sidebar.php"); ?>

<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1 class="m-0">Guest Management</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.html">Home</a></li>
                        <li class="breadcrumb-item active">Guest Management</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">

            <!-- Stats boxes -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Guest Management Tools</h3>
                            <div class="card-tools">
                                <button class="btn btn-primary" data-toggle="modal" data-target="#addGuestModal">
                                    <i class="fas fa-plus"></i> Add New Guest
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-info"><i class="fas fa-users"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total Guests</span>
                                            <span class="info-box-number" id="totalGuests">0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-success"><i class="fas fa-bed"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Currently Staying</span>
                                            <span class="info-box-number" id="currentlyStaying">0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-warning"><i class="fas fa-calendar-check"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Upcoming Arrivals</span>
                                            <span class="info-box-number" id="upcomingArrivals">0</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="info-box">
                                        <span class="info-box-icon bg-primary"><i class="fas fa-crown"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">VIP Guests</span>
                                            <span class="info-box-number" id="vipGuests">0</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Guests -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card filter-box">
                        <div class="card-body">
                            <h5 class="card-title">Filter Guests</h5>
                            <form class="form-inline" id="guestFilterForm">
                                <div class="form-group mr-3 mb-2">
                                    <label for="statusFilter" class="mr-2">Status:</label>
                                    <select class="form-control" id="statusFilter" name="status">
                                        <option value="">All Guests</option>
                                        <option value="staying">Currently Staying</option>
                                        <option value="upcoming">Upcoming Arrivals</option>
                                        <option value="checkedout">Checked Out</option>
                                        <option value="vip">VIP Guests</option>
                                    </select>
                                </div>
                                <div class="form-group mr-3 mb-2">
                                    <label for="searchGuest" class="mr-2">Search:</label>
                                    <input type="text" class="form-control" id="searchGuest" name="search" placeholder="Name, email, phone...">
                                </div>
                                <button type="submit" class="btn btn-primary mb-2">
                                    <i class="fas fa-filter"></i> Apply Filters
                                </button>
                                <button type="reset" class="btn btn-default mb-2 ml-2" id="resetFilter">
                                    <i class="fas fa-redo"></i> Reset
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guest Table -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">All Guests</h3>
                            <div class="card-tools">
                                <div class="input-group input-group-sm" style="width: 200px;">
                                    <input type="text" id="tableSearch" class="form-control float-right" placeholder="Search guests...">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-default" id="searchBtn">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap" id="guestTable">
                                <thead>
                                    <tr>
                                        <th>Guest</th>
                                        <th>Contact</th>
                                        <th>Status</th>
                                        <th>Current Stay</th>
                                        <th>Loyalty Tier</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Dynamic rows loaded here -->
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer clearfix">
                            <ul class="pagination pagination-sm m-0 float-right" id="pagination">
                                <!-- Dynamic pagination -->
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</div>

<!-- Add Guest Modal (Full UI preserved) -->
<div class="modal fade" id="addGuestModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Guest</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="addGuestForm">
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>First Name</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Last Name</label>
                            <input type="text" class="form-control" name="last_name" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Email Address</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                        <div class="form-group col-md-6">
                            <label>Phone Number</label>
                            <input type="text" class="form-control" name="phone">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Country</label>
                            <select class="form-control" name="country">
                                <option selected>United States</option>
                                <option>United Kingdom</option>
                                <option>Canada</option>
                                <option>Australia</option>
                                <option>Germany</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>ID Type</label>
                            <select class="form-control" name="id_type">
                                <option selected>Passport</option>
                                <option>Driver's License</option>
                                <option>National ID</option>
                                <option>Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>ID Number</label>
                        <input type="text" class="form-control" name="id_number">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea class="form-control" name="address" rows="2"></textarea>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label>Loyalty Tier</label>
                            <select class="form-control" name="loyalty_tier">
                                <option selected>Standard</option>
                                <option>Silver</option>
                                <option>Gold</option>
                                <option>Platinum</option>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Special Preferences</label>
                            <select class="form-control" name="preferences[]" multiple>
                                <option>Non-smoking room</option>
                                <option>High floor</option>
                                <option>Early check-in</option>
                                <option>Late check-out</option>
                                <option>Airport transfer</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Additional Notes</label>
                        <textarea class="form-control" name="notes" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Room</label>
                        <select class="form-control" name="room_id">
                            <option value="">-- Select Room --</option>
                            <?php
                                $rooms = $pdo->query("SELECT id, room_number, room_type FROM rooms")->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($rooms as $room) {
                                    echo "<option value='{$room['id']}'>Room {$room['room_number']} - {$room['room_type']}</option>";
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control" name="status">
                            <option value="upcoming">Upcoming</option>
                            <option value="staying">Checked In</option>
                            <option value="checkedout">Checked Out</option>
                            <option value="vip">VIP</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Add Guest</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="main-footer">
    <strong>Copyright &copy; 2023 <a href="#">Luxury Haven Hotel</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block"><b>Version</b> 1.0.0</div>
</footer>
<aside class="control-sidebar control-sidebar-dark"></aside>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
$(document).ready(function(){

    function updateStats(guests){
        let total=guests.length, staying=0, upcoming=0, vip=0;
        guests.forEach(g=>{
            if(g.status=='staying') staying++;
            else if(g.status=='upcoming') upcoming++;
            else if(g.status=='vip') vip++;
        });
        $('#totalGuests').text(total);
        $('#currentlyStaying').text(staying);
        $('#upcomingArrivals').text(upcoming);
        $('#vipGuests').text(vip);
    }

    function fetchGuests(filters={}){
        $.ajax({
            url:'/admin/ajax/guest_api.php',
            method:'GET',
            data:{...filters, action:'fetch'},
            dataType:'json',
            success:function(res){
                const tbody = $('#guestTable tbody');
                tbody.empty();
                if(res.success){
                    updateStats(res.data);
                    res.data.forEach(g=>{
                        const row=`<tr>
                            <td>${g.first_name} ${g.last_name}<br>ID: ${g.id_number || 'N/A'}</td>
                            <td>${g.email || '-'}<br>${g.phone || '-'}</td>
                            <td><span class="badge bg-${g.status==='staying'?'success':g.status==='upcoming'?'info':g.status==='checkedout'?'secondary':'danger'}">${g.status}</span></td>
                            <td>${g.room_number? 'Room '+g.room_number+' - '+g.room_type : '-'}</td>
                            <td>${g.loyalty_tier || '-'}</td>
                            <td>
                                <button class="btn btn-sm btn-primary editGuest" data-id="${g.id}"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn btn-sm btn-danger deleteGuest" data-id="${g.id}"><i class="fas fa-trash"></i> Delete</button>
                            </td>
                        </tr>`;
                        tbody.append(row);
                    });
                }
            }
        });
    }

    fetchGuests();

    // Add or Update Guest
    $('#addGuestForm').on('submit', function(e){
        e.preventDefault();
        let action = $('#addGuestForm [name="id"]').length ? 'update' : 'create';
        $.post('/admin/ajax/guest_api.php', $(this).serialize()+'&action='+action, function(res){
            alert(res.message);
            if(res.success){
                $('#addGuestModal').modal('hide');   // hide modal
                $('#addGuestForm')[0].reset();       // reset form
                $('#addGuestForm [name="id"]').remove(); // remove hidden id
                $('#addGuestModal .modal-title').text('Add New Guest'); // reset title
                fetchGuests();                        // refresh table
            }
        }, 'json');
    });

    // Delete Guest
    $(document).on('click','.deleteGuest',function(){
        if(confirm('Are you sure?')){
            $.post('/admin/ajax/guest_api.php',{id:$(this).data('id'),action:'delete'},function(res){
                alert(res.message);
                fetchGuests();
            },'json');
        }
    });

    // Filter Guests
    $('#guestFilterForm').on('submit',function(e){
        e.preventDefault();
        fetchGuests($(this).serializeArray().reduce((a,b)=>({...a,[b.name]:b.value}),{}));
    });
    $('#resetFilter').on('click',function(){fetchGuests();});
    $('#searchBtn').on('click',function(){fetchGuests({search:$('#tableSearch').val()});});

    // Edit Guest
    $(document).on('click','.editGuest', function(){
        const guestId = $(this).data('id');
        $.get('/admin/ajax/guest_api.php', {id: guestId, action:'get'}, function(res){
            if(res.success){
                const g = res.data;
                $('#addGuestForm [name="first_name"]').val(g.first_name);
                $('#addGuestForm [name="last_name"]').val(g.last_name);
                $('#addGuestForm [name="email"]').val(g.email);
                $('#addGuestForm [name="phone"]').val(g.phone);
                $('#addGuestForm [name="country"]').val(g.country);
                $('#addGuestForm [name="id_type"]').val(g.id_type);
                $('#addGuestForm [name="id_number"]').val(g.id_number);
                $('#addGuestForm [name="address"]').val(g.address);
                $('#addGuestForm [name="loyalty_tier"]').val(g.loyalty_tier);
                $('#addGuestForm [name="preferences[]"]').val(g.preferences || []);
                $('#addGuestForm [name="notes"]').val(g.notes);
                $('#addGuestForm [name="room_id"]').val(g.room_id);
                $('#addGuestForm [name="status"]').val(g.status);

                if($('#addGuestForm [name="id"]').length===0){
                    $('#addGuestForm').append('<input type="hidden" name="id" value="'+guestId+'">');
                } else {
                    $('#addGuestForm [name="id"]').val(guestId);
                }

                $('#addGuestModal .modal-title').text('Edit Guest'); // change modal title
                $('#addGuestModal').modal('show');
            } else {
                alert(res.message);
            }
        },'json');
    });

    // Reset modal title when closed
    $('#addGuestModal').on('hidden.bs.modal', function(){
        $('#addGuestModal .modal-title').text('Add New Guest');
        $('#addGuestForm')[0].reset();
        $('#addGuestForm [name="id"]').remove();
    });

});

</script>
