<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Aduan PDT Bagan Datuk</title>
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
        
        .header {
            background: white;
            padding: 25px;
            border-radius: 15px 15px 0 0;
            text-align: center;
            border-bottom: 5px solid #ffd700;
        }
        
        .header h1 {
            color: #1e3c72;
            font-size: 24px;
        }
        
        .header p {
            color: #666;
            margin-top: 10px;
        }
        
        .header .charter {
            background: #fff3cd;
            padding: 10px;
            margin-top: 15px;
            border-radius: 8px;
            color: #856404;
            font-weight: bold;
        }
        
        .form-container {
            background: white;
            padding: 30px;
            border-radius: 0 0 15px 15px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #333;
        }
        
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        
        textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        button {
            background: #1e3c72;
            color: white;
            padding: 14px 30px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
        }
        
        button:hover {
            background: #2a5298;
        }
        
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .tracking-link {
            text-align: center;
            margin-top: 20px;
        }
        
        .tracking-link a {
            color: #1e3c72;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div style="display: flex; align-items: center; justify-content: center; gap: 20px; flex-wrap: wrap;">
        <img src="jata-perak.png" alt="Jata Perak" style="height: 120px; width: auto;">
        <div>
            <h1 style="margin: 0;">PEJABAT DAERAH DAN TANAH<br>BAGAN DATUK</h1>
            <p style="margin; 10px 0 0 0:">Sistem Aduan Awam Online</p>
            <div class="charter">
                📋 MENGIKUT PIAGAM PELANGGAN: Aduan akan dijawab dalam masa 14 HARI BEKERJA
            </div>
        </div>
        
        <div class="form-container">
            <?php if(isset($_GET['success'])): ?>
                <div class="success">
                    ✅ Aduan berjaya dihantar! Nombor rujukan anda: <strong><?php echo htmlspecialchars($_GET['tracking']); ?></strong><br>
                    Sila simpan nombor ini untuk semakan status aduan.
                </div>
            <?php endif; ?>
            
            <?php if(isset($_GET['error'])): ?>
                <div class="error">
                    ❌ Ralat: <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>
            
            <form action="submit_complaint.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Nama Penuh (Optional - Boleh letak "Anonymous")</label>
                    <input type="text" name="name" placeholder="Cth: Ahmad Bin Abdullah">
                </div>
                
                <div class="form-group">
                    <label>Nombor Telefon (Optional - Untuk status updates)</label>
                    <input type="tel" name="phone" placeholder="Cth: 0123456789">
                </div>
                
                <div class="form-group">
                    <label>Kategori Aduan *</label>
                    <select name="category" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Service">Perkhidmatan (Service) - Contoh: Kerenah birokrasi, lambat layanan</option>
                        <option value="Facility">Kemudahan (Facility) - Contoh: Kerusi rosak, tandas kotor</option>
                        <option value="Suggestion">Cadangan (Suggestion) - Untuk penambahbaikan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Bahagian Yang Berkaitan *</label>
                    <select name="department" required>
                        <option value="">-- Pilih Bahagian --</option>
                        <option value="Khidmat Pengurusan">Khidmat Pengurusan</option>
                        <option value="Pembangunan Luar Bandar">Pembangunan Luar Bandar</option>
                        <option value="Pengurusan Tanah (Hasil)">Pengurusan Tanah (Hasil)</option>
                        <option value="Pengurusan Tanah (Pelupusan)">Pengurusan Tanah (Pelupusan)</option>
                        <option value="Penguatkuasaan">Penguatkuasaan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Butiran Aduan / Cadangan *</label>
                    <textarea name="complaint_text" placeholder="Sila terangkan aduan atau cadangan anda dengan jelas..." required></textarea>
                </div>
                
                <div class="form-group">
                    <label>Gambar (Optional - Max 5MB)</label>
                    <input type="file" name="photo" accept="image/jpeg,image/png">
                </div>
                
                <button type="submit">HANTAR ADUAN</button>
            </form>
            
            <div class="tracking-link">
                <a href="track.php">🔍 Semak Status Aduan Anda</a>
            </div>
        </div>
    </div>
</body>
</html>