<?php
require_once 'database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = trim($_POST['text'] ?? '');
    $author = trim($_POST['author'] ?? '');
    
    if (empty($text)) {
        $error = 'Teks quote tidak boleh kosong!';
    } elseif (empty($author)) {
        $error = 'Nama penulis tidak boleh kosong!';
    } else {
        if (addQuote($text, $author)) {
            $success = 'Quote berhasil ditambahkan!';
            // Reset form
            $_POST = [];
        } else {
            $error = 'Gagal menambahkan quote. Silakan coba lagi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Quote Baru</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container {
            max-width: 600px;
            width: 100%;
        }
        
        .header {
            text-align: center;
            margin-bottom: 40px;
            color: white;
        }
        
        .header h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }
        
        .header p {
            font-size: 1.1em;
            opacity: 0.9;
        }
        
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 1.05em;
        }
        
        textarea,
        input[type="text"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1em;
            font-family: inherit;
            transition: border-color 0.3s ease;
        }
        
        textarea:focus,
        input[type="text"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        textarea {
            min-height: 150px;
            resize: vertical;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 25px;
            font-weight: 500;
        }
        
        .alert-error {
            background: #fee;
            color: #c33;
            border-left: 4px solid #c33;
        }
        
        .alert-success {
            background: #efe;
            color: #3c3;
            border-left: 4px solid #3c3;
        }
        
        .btn {
            padding: 14px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            cursor: pointer;
            border: none;
            font-size: 1em;
            width: 100%;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #f5f5f5;
            color: #666;
            margin-top: 15px;
            text-align: center;
        }
        
        .btn-secondary:hover {
            background: #e0e0e0;
        }
        
        .form-actions {
            margin-top: 30px;
        }
        
        .char-count {
            text-align: right;
            font-size: 0.85em;
            color: #999;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✍️ Buat Quote Baru</h1>
            <p>Bagikan kata-kata inspiratif Anda</p>
        </div>
        
        <div class="form-card">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    ✅ <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="text">Teks Quote *</label>
                    <textarea 
                        id="text" 
                        name="text" 
                        placeholder="Tulis quote inspiratif Anda di sini..."
                        required
                        maxlength="500"
                        oninput="updateCharCount()"
                    ><?php echo htmlspecialchars($_POST['text'] ?? ''); ?></textarea>
                    <div class="char-count">
                        <span id="charCount">0</span>/500 karakter
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="author">Penulis *</label>
                    <input 
                        type="text" 
                        id="author" 
                        name="author" 
                        placeholder="Nama penulis quote"
                        value="<?php echo htmlspecialchars($_POST['author'] ?? ''); ?>"
                        required
                        maxlength="255"
                    >
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        💾 Simpan Quote
                    </button>
                    <a href="quotes.php" class="btn btn-secondary">
                        👁️ Lihat Semua Quotes
                    </a>
                    <a href="index.php" class="btn btn-secondary">
                        🏠 Kembali ke Home
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function updateCharCount() {
            const textarea = document.getElementById('text');
            const charCount = document.getElementById('charCount');
            charCount.textContent = textarea.value.length;
        }
        
        // Update char count on page load
        window.addEventListener('load', updateCharCount);
    </script>
</body>
</html>
