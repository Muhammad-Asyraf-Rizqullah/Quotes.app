<?php
require_once 'database.php';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    deleteQuote($id);
    header('Location: quotes.php');
    exit;
}

$quotes = getAllQuotes();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Semua Quotes</title>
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
        }
        
        .container {
            max-width: 900px;
            margin: 0 auto;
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
        
        .actions {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-block;
            cursor: pointer;
            border: none;
            font-size: 1em;
        }
        
        .btn-primary {
            background: white;
            color: #667eea;
        }
        
        .btn-primary:hover {
            background: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-secondary {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 2px solid white;
        }
        
        .btn-secondary:hover {
            background: rgba(255,255,255,0.3);
        }
        
        .btn-danger {
            background: #ff4757;
            color: white;
            padding: 8px 15px;
            font-size: 0.9em;
        }
        
        .btn-danger:hover {
            background: #ff3838;
        }
        
        .quotes-list {
            display: grid;
            gap: 20px;
        }
        
        .quote-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }
        
        .quote-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.3);
        }
        
        .quote-text {
            font-size: 1.2em;
            line-height: 1.6;
            color: #333;
            margin-bottom: 15px;
            font-style: italic;
        }
        
        .quote-text::before {
            content: '"';
            font-size: 2em;
            color: #667eea;
            opacity: 0.3;
        }
        
        .quote-text::after {
            content: '"';
            font-size: 2em;
            color: #667eea;
            opacity: 0.3;
        }
        
        .quote-author {
            font-weight: 600;
            color: #764ba2;
            font-size: 1.1em;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .quote-author::before {
            content: '— ';
        }
        
        .quote-date {
            font-size: 0.85em;
            color: #999;
            margin-top: 10px;
        }
        
        .empty-state {
            background: white;
            border-radius: 12px;
            padding: 60px 30px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
        .empty-state-icon {
            font-size: 4em;
            margin-bottom: 20px;
        }
        
        .empty-state h2 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: #666;
            margin-bottom: 20px;
        }
        
        .quote-actions {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📖 Semua Quotes</h1>
            <p>Koleksi kata-kata inspiratif untuk Anda</p>
        </div>
        
        <div class="actions">
            <a href="index.php" class="btn btn-secondary">← Kembali ke Home</a>
            <a href="create.php" class="btn btn-primary">+ Buat Quote Baru</a>
        </div>
        
        <?php if (empty($quotes)): ?>
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h2>Belum Ada Quotes</h2>
                <p>Mulai tambahkan quotes inspiratif Anda!</p>
                <a href="create.php" class="btn btn-primary">Buat Quote Pertama</a>
            </div>
        <?php else: ?>
            <div class="quotes-list">
                <?php foreach ($quotes as $quote): ?>
                    <div class="quote-card">
                        <div class="quote-text">
                            <?php echo htmlspecialchars($quote['text']); ?>
                        </div>
                        <div class="quote-author">
                            <span><?php echo htmlspecialchars($quote['author']); ?></span>
                            <div class="quote-actions">
                                <a href="?delete=<?php echo $quote['id']; ?>" 
                                   class="btn btn-danger" 
                                   onclick="return confirm('Yakin ingin menghapus quote ini?')">
                                    🗑️ Hapus
                                </a>
                            </div>
                        </div>
                        <div class="quote-date">
                            📅 <?php echo date('d M Y, H:i', strtotime($quote['created_at'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
