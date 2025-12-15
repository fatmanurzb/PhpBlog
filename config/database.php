<?php
// constants.php dosyasını dahil et
require __DIR__ . '/constants.php';

// MySQL bağlantısını kur
// Root şifresiz XAMPP için DB_PASS doğrudan boş string olarak veriyoruz
$connection = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Bağlantıyı kontrol et
if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}

// İsteğe bağlı: bağlantıyı test etmek için
// echo "✅ Bağlantı başarılı!";
