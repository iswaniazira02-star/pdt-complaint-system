<?php
session_start();
require_once 'db_connect.php';

// Simple login (change password below)
$admin_password = 'pdt2026'; // CHANGE THIS TO SOMETHING SECURE

if(isset($_POST['login'])) {
    if($_POST['password'] === $admin_password) {
        $_SESSION['admin'] = true;
    }
}

if(isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

if(!isset($_SESSION['admin'])) {
    // Show login form
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - PDT Bagan Datuk</title>
    <style>
        body { font-family: Arial; background: #1e3c72; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-box { background: white; padding: 30px; border-radius: 10px; width: 300px; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { width: 100%; padding: 10px; background: #1e3c72; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>PDT Bagan Datuk - Admin</h2>
        <form method="POST">
            <input type="password" name="password" placeholder="Enter Password" required>
            <button type="submit" name="login">Login</button>
        </form>
    </div>
</body>
</html>
<?php
    exit;
}

// Admin panel continues here
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - PDT Bagan Datuk</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; margin: 0; padding: 20px; }
        .header { background: #1e3c72; color: white; padding: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; }
        .container { max-width: 1200px; margin: 0 auto; }
        table { width: 100%; background: white; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #2a5298; color: white; }
        .overdue-row { background: #fff3cd; }
        select, textarea { padding: 5px; }
        .btn { padding: 5px 10px; background: #28a745; color: white; text-decoration: none; border: none; cursor: pointer; }
        .export-btn { background: #17a2b8; margin-bottom: 20px; display: inline-block; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Pejabat Daerah dan Tanah Bagan Datuk - Sistem Pengurusan Aduan</h2>
        <a href="?logout=1" style="color: white;">Logout</a>
    </div>
    
    <div class="container">
        <a href="?export=sispaa" class="btn export-btn">📊 Export to SISPAA (CSV)</a>
        
        <?php
        // Handle status update
        if(isset($_POST['update_status'])) {
            $sql = "UPDATE complaints SET status = :status, citizen_feedback = :feedback, resolved_at = IF(:status = 'Resolved', NOW(), resolved_at) WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':status' => $_POST['status'],
                ':feedback' => $_POST['feedback'],
                ':id' => $_POST['complaint_id']
            ]);
            echo "<p style='color: green;'>✅ Status updated!</p>";
        }
        
        // Handle SISPAA export
        if(isset($_GET['export']) && $_GET['export'] == 'sispaa') {
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="sispaa_export_' . date('Y-m-d') . '.csv"');
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Tracking ID', 'Date', 'Name', 'Phone', 'Category', 'Complaint', 'Department', 'Status', 'Due Date', 'Resolution']);
            
            $stmt = $pdo->query("SELECT * FROM complaints ORDER BY created_at DESC");
            while($row = $stmt->fetch()) {
                fputcsv($output, [
                    $row['tracking_id'],
                    $row['created_at'],
                    $row['name'],
                    $row['phone'],
                    $row['category'],
                    $row['complaint_text'],
                    $row['department_assigned'],
                    $row['status'],
                    $row['due_date'],
                    $row['citizen_feedback']
                ]);
            }
            fclose($output);
            exit;
        }
        
        // Show complaints
        $stmt = $pdo->query("SELECT * FROM complaints ORDER BY 
                            CASE WHEN due_date < CURDATE() AND status != 'Resolved' THEN 0 ELSE 1 END, 
                            due_date ASC");
        $complaints = $stmt->fetchAll();
        
        $overdue_count = 0;
        foreach($complaints as $c) {
            if(strtotime($c['due_date']) < time() && $c['status'] != 'Resolved') $overdue_count++;
        }
        ?>
        
        <div style="background: <?php echo $overdue_count > 0 ? '#dc3545' : '#28a745'; ?>; color: white; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
            ⚠️ Aduan Lewat (Melebihi 14 hari): <strong><?php echo $overdue_count; ?></strong>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Tracking ID</th>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Department</th>
                    <th>Complaint</th>
                    <th>Status</th>
                    <th>Due Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($complaints as $c): 
                    $is_overdue = (strtotime($c['due_date']) < time()) && $c['status'] != 'Resolved';
                ?>
                    <tr class="<?php echo $is_overdue ? 'overdue-row' : ''; ?>">
                        <td><?php echo htmlspecialchars($c['tracking_id']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($c['created_at'])); ?></td>
                        <td><?php echo htmlspecialchars($c['name']); ?></td>
                        <td><?php echo $c['category']; ?></td>
                        <td><?php echo $c['department_assigned']; ?></td>
                        <td style="max-width: 300px;"><?php echo substr(htmlspecialchars($c['complaint_text']), 0, 100); ?>...</td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="complaint_id" value="<?php echo $c['id']; ?>">
                                <select name="status">
                                    <option value="New" <?php echo $c['status'] == 'New' ? 'selected' : ''; ?>>New</option>
                                    <option value="Processing" <?php echo $c['status'] == 'Processing' ? 'selected' : ''; ?>>Processing</option>
                                    <option value="Resolved" <?php echo $c['status'] == 'Resolved' ? 'selected' : ''; ?>>Resolved</option>
                                    <option value="Rejected" <?php echo $c['status'] == 'Rejected' ? 'selected' : ''; ?>>Rejected</option>
                                </select>
                        </td>
                        <td style="color: <?php echo $is_overdue ? 'red' : 'green'; ?>; font-weight: bold;">
                            <?php echo date('d/m/Y', strtotime($c['due_date'])); ?>
                            <?php if($is_overdue): ?> (LEWAT!) <?php endif; ?>
                        </td>
                        <td>
                                <textarea name="feedback" placeholder="Resolution notes" rows="2" style="width: 200px;"><?php echo htmlspecialchars($c['citizen_feedback']); ?></textarea>
                                <button type="submit" name="update_status" class="btn">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>