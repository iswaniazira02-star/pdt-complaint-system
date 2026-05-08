<?php
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $name = !empty($_POST['name']) ? $_POST['name'] : 'Anonymous';
    $phone = $_POST['phone'] ?? '';
    $category = $_POST['category'];
    $complaint_text = $_POST['complaint_text'];
    $department = $_POST['department'];
    
    // Generate unique tracking ID: BPDT-YYYYMMDD-XXXX
    $date_code = date('Ymd');
    $random = strtoupper(substr(uniqid(), -4));
    $tracking_id = "BPDT-{$date_code}-{$random}";
    
    // Calculate due date (14 days from today)
    $due_date = date('Y-m-d', strtotime('+14 days'));
    
    // Handle photo upload
    $photo_path = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $file_ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo_path = $upload_dir . $tracking_id . '.' . $file_ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path);
    }
    
    // Insert into database
    $sql = "INSERT INTO complaints (tracking_id, name, phone, category, complaint_text, photo, status, due_date, department_assigned) 
            VALUES (:tracking_id, :name, :phone, :category, :complaint_text, :photo, 'New', :due_date, :department)";
    
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        ':tracking_id' => $tracking_id,
        ':name' => $name,
        ':phone' => $phone,
        ':category' => $category,
        ':complaint_text' => $complaint_text,
        ':photo' => $photo_path,
        ':due_date' => $due_date,
        ':department' => $department
    ]);
    
    if ($result) {
        // Redirect with success
        header("Location: index.php?success=1&tracking=" . urlencode($tracking_id));
    } else {
        header("Location: index.php?error=Failed to save complaint");
    }
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>