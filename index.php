<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quotes App - Home</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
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
        
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .menu-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            display: block;
        }
        
        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        }
        
        .menu-icon {
            font-size: 3em;
            margin-bottom: 20px;
        }
        
        .menu-card h2 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #333;
        }
        
        .menu-card p {
            color: #666;
            font-size: 0.95em;
        }
        
        .icon-quotes {
            color: #667eea;
        }
        
        .icon-create {
            color: #764ba2;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✨ Quotes App</h1>
            <p>Kumpulan kata-kata inspiratif untuk Anda</p>
        </div>
        
        <div class="menu-grid">
            <a href="quotes.php" class="menu-card">
                <div class="menu-icon icon-quotes">📖</div>
                <h2>Lihat Quotes</h2>
                <p>Jelajahi koleksi quotes inspiratif</p>
            </a>
            
            <a href="create.php" class="menu-card">
                <div class="menu-icon icon-create">✍️</div>
                <h2>Buat Quotes</h2>
                <p>Tambahkan quotes baru Anda sendiri</p>
            </a>
        </div>
    </div>
</body>
</html>
