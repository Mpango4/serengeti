<?php
header('Content-Type: application/json');
require_once 'config.php'; // provides $pdo

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    // ------------------- FETCH -------------------
    if ($action === 'fetch') {
        $general = $pdo->query("SELECT * FROM general_settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        $website = $pdo->query("SELECT * FROM website_settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        $seo     = $pdo->query("SELECT * FROM seo_settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        $social  = $pdo->query("SELECT * FROM social_media_settings LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        $about  = $pdo->query("SELECT * FROM about_us LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        echo json_encode(['success' => true, 'data' => [
            'general' => $general,
            'website' => $website,
            'seo'     => $seo,
            'social'  => $social,
            'about'  => $about
        ]]);
        exit;
    }

    // ------------------- GENERAL -------------------
    if ($action === 'update_general') {
        $stmt = $pdo->prepare("UPDATE general_settings 
            SET hotel_name=?, hotel_email=?, hotel_phone=?, hotel_address=? WHERE id=1");
        $stmt->execute([
            $_POST['hotelName'],
            $_POST['hotelEmail'],
            $_POST['hotelPhone'],
            $_POST['hotelAddress']
        ]);

        echo json_encode(['success' => true, 'message' => 'General settings updated successfully']);
        exit;
    }

    // ------------------- WEBSITE -------------------
    if ($action === 'update_website') {
        $logoPath = null;

       $targetDir = "uploads/logo/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $logoPath = $targetDir . basename($_FILES['logoUpload']['name']);
        move_uploaded_file($_FILES['logoUpload']['tmp_name'], $logoPath);




        

        if ($logoPath) {
            $stmt = $pdo->prepare("UPDATE website_settings 
                SET website_title=?, meta_description=?, logo_path=? WHERE id=1");
            $stmt->execute([
                $_POST['websiteTitle'],
                $_POST['metaDescription'],
                $logoPath
            ]);
        } else {
            $stmt = $pdo->prepare("UPDATE website_settings 
                SET website_title=?, meta_description=? WHERE id=1");
            $stmt->execute([
                $_POST['websiteTitle'],
                $_POST['metaDescription']
            ]);
        }

        echo json_encode(['success' => true, 'message' => 'Website settings updated successfully']);
        exit;
    }

    // ------------------- SEO -------------------
    if ($action === 'update_seo') {
        $stmt = $pdo->prepare("UPDATE seo_settings 
            SET meta_title_default=?, meta_description_default=?, meta_keywords=?, google_analytics=?, google_verification=? 
            WHERE id=1");
        $stmt->execute([
            $_POST['metaTitleDefault'],
            $_POST['metaDescriptionDefault'],
            $_POST['metaKeywords'],
            $_POST['googleAnalytics'],
            $_POST['googleVerification']
        ]);

        echo json_encode(['success' => true, 'message' => 'SEO settings updated successfully']);
        exit;
    }



     // ------------------- ABOUT -------------------
    if ($action === 'update_about') {
        $aboutImagePath = null;

        // Handle About Image Upload
        if (!empty($_FILES['aboutImageUpload']['name'])) {
            $targetDir = "uploads/about/";
            if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
            $aboutImagePath = "uploads/about/" . basename($_FILES['aboutImageUpload']['name']);
            move_uploaded_file($_FILES['aboutImageUpload']['tmp_name'], $targetDir . basename($_FILES['aboutImageUpload']['name']));
        }

        $sql = "UPDATE about_us SET about_title=?, about_text=?";
        $params = [$_POST['aboutTitle'], $_POST['aboutText']];

        if ($aboutImagePath) {
            $sql .= ", about_image=?";
            $params[] = $aboutImagePath;
        }

        $sql .= " WHERE id=1";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        echo json_encode(['success' => true, 'message' => 'About Us section updated successfully']);
        exit;
    }

    // ------------------- SOCIAL -------------------
    if ($action === 'update_social') {
        $stmt = $pdo->prepare("UPDATE social_media_settings 
            SET facebook=?, twitter=?, instagram=?, linkedin=?, youtube=? WHERE id=1");
        $stmt->execute([
            $_POST['facebookUrl'],
            $_POST['twitterUrl'],
            $_POST['instagramUrl'],
            $_POST['linkedinUrl'],
            $_POST['youtubeUrl']
        ]);

        echo json_encode(['success' => true, 'message' => 'Social media settings updated successfully']);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
