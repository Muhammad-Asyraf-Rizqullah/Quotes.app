<?php
// Konfigurasi database SQLite
define('DB_PATH', __DIR__ . '/quotes.db');

// Fungsi untuk mendapatkan koneksi database
function getConnection() {
    try {
        $db = new PDO('sqlite:' . DB_PATH);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $db;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}

// Fungsi untuk membuat tabel jika belum ada
function initDatabase() {
    $db = getConnection();
    $query = "CREATE TABLE IF NOT EXISTS quotes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        text TEXT NOT NULL,
        author VARCHAR(255) NOT NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $db->exec($query);
    
    // Insert sample data jika tabel masih kosong
    $count = $db->query("SELECT COUNT(*) FROM quotes")->fetchColumn();
    if ($count == 0) {
        $sampleQuotes = [
            ["Kesuksesan adalah hasil dari persiapan, kerja keras, dan belajar dari kegagalan.", "Colin Powell"],
            ["Cara terbaik untuk memprediksi masa depan adalah dengan menciptakannya.", "Peter Drucker"],
            ["Jangan menunggu. Waktu tidak akan pernah tepat.", "Napoleon Hill"],
            ["Kesempatan tidak datang dua kali. Kamu harus bangkit dan membuatnya.", "Chris Grosser"],
            ["Mimpi besar dimulai dari langkah kecil.", "Anonim"]
        ];
        
        $stmt = $db->prepare("INSERT INTO quotes (text, author) VALUES (?, ?)");
        foreach ($sampleQuotes as $quote) {
            $stmt->execute($quote);
        }
    }
}

// Fungsi untuk mendapatkan semua quotes
function getAllQuotes() {
    $db = getConnection();
    $stmt = $db->query("SELECT * FROM quotes ORDER BY created_at DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fungsi untuk menambah quote baru
function addQuote($text, $author) {
    $db = getConnection();
    $stmt = $db->prepare("INSERT INTO quotes (text, author) VALUES (?, ?)");
    return $stmt->execute([$text, $author]);
}

// Fungsi untuk menghapus quote
function deleteQuote($id) {
    $db = getConnection();
    $stmt = $db->prepare("DELETE FROM quotes WHERE id = ?");
    return $stmt->execute([$id]);
}

// Inisialisasi database saat file di-include
initDatabase();
