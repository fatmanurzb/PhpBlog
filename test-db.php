<?php
$connection = mysqli_connect('localhost', 'root', '', 'blog');

if ($connection) {
    echo "✅ Bağlantı başarılı!";
} else {
    echo "❌ Hata: " . mysqli_connect_error();
}
