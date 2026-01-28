
<?php
try {
    // Veritabanı adının 'ogrenci_sistemi' olduğundan emin ol
    $db = new PDO("mysql:host=localhost;dbname=ogrenci_sistemi;charset=utf8", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Veritabanı bağlantı hatası: " . $e->getMessage();
    die();
}
?>
