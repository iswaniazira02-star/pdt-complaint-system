<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semak Status Aduan - PDT Bagan Datuk</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            padding: 30px;
        }
        
        h1 {
            color: #1e3c72;
            margin-bottom: 20px;
        }
        
        .search-box {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }
        
        .search-box input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        
        .search-box button {
            padding: 12px 24px;
            background: #1e3c72;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        
        .result {
            border-top: 2px solid #eee;
            padding-top: 20px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
        }
        
        .status-New { background: #ffc107; color: #333; }
        .status-Processing { background: #17a2b8; color: white; }
        .status-Resolved { background: #28a745; color: white; }
        .status-Rejected { background: #dc3545; color: white; }
        
        .overdue {
            background: #dc3545;
            color: white;
            padding: 10px;
            border-radius: 8px;
            margin-top: 15px;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #1e3c72;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>🔍 Semak Status Aduan</h1>
            
            <form method="GET" class="search-box">
                <input type="text" name="tracking" placeholder="Masukkan Nombor Rujukan (cth: BPDT-20240101-ABCD)" value="<?php echo htmlspecialchars($_GET['tracking'] ?? ''); ?>">
                <button type="submit">Semak</button>
            </form>
            
            <?php if(isset($_GET['tracking']) && !empty($_GET['tracking'])): 
                require_once 'db_connect.php';
                $tracking = $_GET['tracking'];
                
                $stmt = $pdo->prepare("SELECT * FROM complaints WHERE tracking_id = ?");
                $stmt->execute([$tracking]);
                $complaint = $stmt->fetch();
                
                if($complaint):
                    $is_overdue = (strtotime($complaint['due_date']) < time()) && $complaint['status'] != 'Resolved';
            ?>
                <div class="result">
                    <h3>Nombor Rujukan: <?php echo htmlspecialchars($complaint['tracking_id']); ?></h3>
                    
                    <p><strong>Status:</strong> 
                        <span class="status-badge status-<?php echo $complaint['status']; ?>">
                            <?php echo $complaint['status']; ?>
                        </span>
                    </p>
                    
                    <p><strong>Tarikh Aduan:</strong> <?php echo date('d/m/Y', strtotime($complaint['created_at'])); ?></p>
                    <p><strong>Tarikh Akhir (14 hari):</strong> <?php echo date('d/m/Y', strtotime($complaint['due_date'])); ?></p>
                    
                    <?php if($is_overdue): ?>
                        <div class="overdue">
                            ⚠️ ADUAN LEWAT DARIPADA TARIKH AKHIR. Sila hubungi Pejabat Daerah di 05-646 6405.
                        </div>
                    <?php endif; ?>
                    
                    <p><strong>Kategori:</strong> <?php echo htmlspecialchars($complaint['category']); ?></p>
                    <p><strong>Bahagian:</strong> <?php echo htmlspecialchars($complaint['department_assigned']); ?></p>
                    <p><strong>Aduan:</strong> <?php echo nl2br(htmlspecialchars($complaint['complaint_text'])); ?></p>
                    
                    <?php if($complaint['citizen_feedback']): ?>
                        <p><strong>Maklum Balas Pejabat:</strong> <?php echo nl2br(htmlspecialchars($complaint['citizen_feedback'])); ?></p>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="result" style="color: red;">
                    ❌ Aduan tidak ditemui. Sila semak nombor rujukan anda.
                </div>
            <?php endif; ?>
            <?php endif; ?>
            
            <a href="index.php" class="back-link">← Kembali ke Laman Utama</a>
        </div>
    </div>
</body>
</html>