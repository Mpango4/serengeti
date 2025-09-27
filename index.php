<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
session_start();
require_once "admin/ajax/config.php";

// --- Parse URL ---
$request = $_SERVER['REQUEST_URI'];
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
$uri = parse_url($request, PHP_URL_PATH);
$base = str_replace('\\', '/', $scriptName);
$path = trim(preg_replace("#^$base#", '', $uri), '/');

// --- Public routes ---
$publicRoutes = ['','home','login','amenities','available','gallery','contact','booking', 'rooms', 'room_details', 'booking-form'];

// --- Authentication check ---
if (!in_array($path, $publicRoutes) && !isset($_SESSION['user_id'])) {
    header("Location: /login");
    exit;
}

// --- Router ---
switch ($path) {
    case '':
    case 'home':
        require 'home.php';
        break;

    case 'login':
        require 'login.php';
        break;

    case 'amenities':
        require 'amenities.php';
        break;

    case 'gallery':
        require 'gallery.php';
        break;

    case 'contact':
        require 'contact.php';
        break;
    case 'rooms':
        require 'rooms.php';
        break;

    case 'room_details':
        require 'room_details.php';
        break;

    case 'booking':
        require 'booking.php';
        break;

    case 'booking-form':
        require 'booking-form.php';
        break;

    case 'logout':
        session_destroy();
        header("Location: /login");
        exit;

    // User Management
    case 'dashboard':
        require 'admin/dashboard.php';
        break;
    case 'user/add':
        require 'admin/user_add.php';
        break;
    case 'rooms/list':
        require 'admin/rooms.php';
        break;
    case 'room/view':
        require 'admin/view_room.php';
        break;
    case 'room/add':
        require 'admin/add_room.php';
        break;

    case 'room/edit':
        require 'admin/edit_room.php';
        break;
    case 'settings':
        require 'admin/settings.php';
        break;


    case 'user/list':
        require 'admin/users.php';
        break;
    case 'users/edit':
        require 'admin/user_edit.php';
        break;
    case 'users/delete':
        require 'admin/user_delete.php';
        break;

     case 'gallery/list':
        require 'admin/gallery.php';
        break;
    case 'gallery/edit':
        require 'admin/gallery_edit.php';
        break;
    case 'gallery/delete':
        require 'admin/gallery_delete.php';
        break;
    case 'gallery/view':
        require 'admin/gallery_view.php';
        break;

     case 'testimonials/list':
        require 'admin/testimonials.php';
        break;
    case 'testimonials/edit':
        require 'admin/testimonials_edit.php';
        break;
    case 'testimonials/delete':
        require 'admin/testimonials_delete.php';
        break;
    case 'testimonials/view':
        require 'admin/testimonials_view.php';
        break;

    case 'bookings/list':
        require 'admin//bookings.php';
        break;
    case 'bookings/list/edit':
        require 'admin//bookings/list_edit.php';
        break;
        
    // API
    case 'api/user':
        require 'admin/ajax/user_api.php';
        break;
    case 'api/login':
        require 'admin/ajax/login_api.php';
        break;
    case 'user/view':
        require 'admin/user_view.php';
        break;
    
    case 'user/edit':
        require 'admin/user_edit.php';
        break;

    case 'guests/list':
        require 'admin/guests.php';
        break;
    case 'amenities/list':
        require 'admin/amenities.php';
        break;

    case 'content/list':
        require 'admin/content.php';
        break;

         case 'help':
        require 'admin/help.php';
        break;

   

    default:
        http_response_code(404);
        echo "<h1>404 - Page Not Found</h1>";
        break;
}
