<?php include("includes/db.php"); ?>
<?php include("includes/nav.php"); ?>
<?php include("includes/sidebar.php"); ?>
<!-- Content Wrapper -->
<div class="content-wrapper">
    <!-- Page Header -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Settings</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="dashboard.html">Home</a></li>
                        <li class="breadcrumb-item active">Settings</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <!-- Settings Section -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <div class="col-md-3">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Settings Menu</h3>
                        </div>
                        <div class="card-body p-0">
                            <ul class="nav nav-pills flex-column settings-nav">
                                <li class="nav-item">
                                    <a href="#general" class="nav-link active" data-toggle="tab">
                                        <i class="fas fa-cog mr-2"></i> General
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#website" class="nav-link" data-toggle="tab">
                                        <i class="fas fa-globe mr-2"></i> Website
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#social" class="nav-link" data-toggle="tab">
                                        <i class="fas fa-share-alt mr-2"></i> Social Media
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#seo" class="nav-link" data-toggle="tab">
                                        <i class="fas fa-search mr-2"></i> SEO
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#about" class="nav-link" data-toggle="tab">
                                        <i class="fas fa-info-circle mr-2"></i> About Us
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Settings Content -->
                <div class="col-md-9">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">System Settings</h3>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <!-- General Settings -->
                                <div class="tab-pane active" id="general">
                                    <form id="generalForm">
                                        <div class="form-group">
                                            <label for="hotelName">Hotel Name</label>
                                            <input type="text" class="form-control" id="hotelName" name="hotelName">
                                        </div>
                                        <div class="form-group">
                                            <label for="hotelEmail">Contact Email</label>
                                            <input type="email" class="form-control" id="hotelEmail" name="hotelEmail">
                                        </div>
                                        <div class="form-group">
                                            <label for="hotelPhone">Contact Phone</label>
                                            <input type="text" class="form-control" id="hotelPhone" name="hotelPhone">
                                        </div>
                                        <div class="form-group">
                                            <label for="hotelAddress">Address</label>
                                            <textarea class="form-control" id="hotelAddress" name="hotelAddress"></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Save General Settings</button>
                                    </form>
                                </div>

                                <!-- Website Settings -->
                                <div class="tab-pane" id="website">
                                    <form id="websiteForm" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="websiteTitle">Website Title</label>
                                            <input type="text" class="form-control" id="websiteTitle" name="websiteTitle">
                                        </div>
                                        <div class="form-group">
                                            <label for="metaDescription">Meta Description</label>
                                            <textarea class="form-control" id="metaDescription" name="metaDescription"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="logoUpload">Logo Upload</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="logoUpload" name="logoUpload">
                                                <label class="custom-file-label" for="logoUpload">Choose file</label>
                                            </div>
                                            <small class="form-text text-muted">Recommended size: 250x80px</small>
                                        </div>
                                        <div class="form-group">
                                            <label>Current Logo:</label>
                                            <div id="currentLogoContainer" class="mt-2">
                                                <img id="currentLogo" src="" class="img-fluid" style="max-height: 80px; display: none;">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Save Website Settings</button>
                                    </form>
                                </div>

                                <!-- Social Media Settings -->
                                <div class="tab-pane" id="social">
                                    <form id="socialForm">
                                        <div class="form-group">
                                            <label for="facebook">Facebook URL</label>
                                            <input type="url" class="form-control" id="facebook" name="facebook">
                                        </div>
                                        <div class="form-group">
                                            <label for="twitter">Twitter URL</label>
                                            <input type="url" class="form-control" id="twitter" name="twitter">
                                        </div>
                                        <div class="form-group">
                                            <label for="instagram">Instagram URL</label>
                                            <input type="url" class="form-control" id="instagram" name="instagram">
                                        </div>
                                        <div class="form-group">
                                            <label for="linkedin">LinkedIn URL</label>
                                            <input type="url" class="form-control" id="linkedin" name="linkedin">
                                        </div>
                                        <div class="form-group">
                                            <label for="youtube">YouTube URL</label>
                                            <input type="url" class="form-control" id="youtube" name="youtube">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Save Social Media Settings</button>
                                    </form>
                                </div>

                                <!-- SEO Settings -->
                                <div class="tab-pane" id="seo">
                                    <form id="seoForm">
                                        <div class="form-group">
                                            <label for="metaTitleDefault">Default Meta Title</label>
                                            <input type="text" class="form-control" id="metaTitleDefault" name="metaTitleDefault">
                                        </div>
                                        <div class="form-group">
                                            <label for="metaDescriptionDefault">Default Meta Description</label>
                                            <textarea class="form-control" id="metaDescriptionDefault" name="metaDescriptionDefault"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="metaKeywords">Meta Keywords</label>
                                            <textarea class="form-control" id="metaKeywords" name="metaKeywords"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="googleAnalytics">Google Analytics ID</label>
                                            <input type="text" class="form-control" id="googleAnalytics" name="googleAnalytics">
                                        </div>
                                        <div class="form-group">
                                            <label for="googleVerification">Google Verification Code</label>
                                            <input type="text" class="form-control" id="googleVerification" name="googleVerification">
                                        </div>
                                        <button type="submit" class="btn btn-primary">Save SEO Settings</button>
                                    </form>
                                </div>

                                <!-- About Us Settings -->
                                <div class="tab-pane" id="about">
                                    <form id="aboutForm" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="aboutTitle">About Title</label>
                                            <input type="text" class="form-control" id="aboutTitle" name="aboutTitle">
                                        </div>
                                        <div class="form-group">
                                            <label for="aboutText">About Text</label>
                                            <textarea class="form-control" id="aboutText" name="aboutText" rows="5"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="aboutImageUpload">About Image</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="aboutImageUpload" name="aboutImageUpload">
                                                <label class="custom-file-label" for="aboutImageUpload">Choose file</label>
                                            </div>
                                            <small class="form-text text-muted">Recommended size: 800x600px</small>
                                        </div>
                                        <div class="form-group">
                                            <label>Current About Image:</label>
                                            <div id="currentAboutImageContainer" class="mt-2">
                                                <img id="currentAboutImage" src="" class="img-fluid" style="max-height: 200px; display: none;">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Save About Us</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- /.col-md-9 -->
            </div>
        </div>
    </section>
</div>

<!-- Footer -->
<footer class="main-footer">
    <strong>&copy; 2023 Luxury Haven Hotel.</strong> All rights reserved.
    <div class="float-right d-none d-sm-inline-block"><b>Version</b> 1.0.0</div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
$(document).ready(function () {
    // Update custom file input label with selected file name
    $('.custom-file-input').on('change', function() {
        let fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').addClass("selected").html(fileName);
    });

    // Load saved settings
    $.ajax({
        url: "/admin/ajax/settings_api.php",
        type: "GET",
        data: { action: "fetch" },
        success: function (res) {
            if (res.success) {
                let g = res.data.general;
                $("#hotelName").val(g.hotel_name);
                $("#hotelEmail").val(g.hotel_email);
                $("#hotelPhone").val(g.hotel_phone);
                $("#hotelAddress").val(g.hotel_address);

                let w = res.data.website;
                $("#websiteTitle").val(w.website_title);
                $("#metaDescription").val(w.meta_description);
                
                // Display current logo if exists
              
                    $("#currentLogo").attr("src","/admin/ajax/"+  w.logo_path).show();
                

                let s = res.data.seo;
                $("#metaTitleDefault").val(s.meta_title_default);
                $("#metaDescriptionDefault").val(s.meta_description_default);
                $("#metaKeywords").val(s.meta_keywords);
                $("#googleAnalytics").val(s.google_analytics);
                $("#googleVerification").val(s.google_verification);

                let sm = res.data.social;
                $("#facebook").val(sm.facebook);
                $("#twitter").val(sm.twitter);
                $("#instagram").val(sm.instagram);
                $("#linkedin").val(sm.linkedin);
                $("#youtube").val(sm.youtube);

                let a = res.data.about;
                $("#aboutTitle").val(a.about_title);
                $("#aboutText").val(a.about_text);
                
                
                // Display current about image if exists
                // Display current about image if exists
                
                    $("#currentAboutImage").attr("src", "/admin/ajax/"+ a.about_image).show();
                
            }
        }
    });

    // General Form
    $("#generalForm").submit(function (e) {
        e.preventDefault();
        $.post("/admin/ajax/settings_api.php", $(this).serialize() + "&action=update_general", function (res) {
            alert(res.message);
        }, "json");
    });

    // Website Form (file upload)
    $("#websiteForm").submit(function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        formData.append("action", "update_website");
        $.ajax({
            url: "/admin/ajax/settings_api.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                alert(res.message);
                if (res.logo_path) {
                    $("#currentLogo").attr("src", res.logo_path + "?t=" + new Date().getTime()).show();
                }
            },
            dataType: "json"
        });
    });

    // SEO Form
    $("#seoForm").submit(function (e) {
        e.preventDefault();
        $.post("/admin/ajax/settings_api.php", $(this).serialize() + "&action=update_seo", function (res) {
            alert(res.message);
        }, "json");
    });

    // Social Media Form
    $("#socialForm").submit(function (e) {
        e.preventDefault();
        $.post("/admin/ajax/settings_api.php", $(this).serialize() + "&action=update_social", function (res) {
            alert(res.message);
        }, "json");
    });

    // About Form
    $("#aboutForm").submit(function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        formData.append("action", "update_about");
        $.ajax({
            url: "/admin/ajax/settings_api.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                alert(res.message);
                if (res.about_image) {
                    $("#currentAboutImage").attr("src", res.about_image + "?t=" + new Date().getTime()).show();
                }
                
            },
            dataType: "json"
        });
    });
});
</script>
</body>
</html> 