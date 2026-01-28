<?php 
include 'db.php'; 
$bolumler = ["Bilgisayar Teknolojileri", "Laborant ve Veteriner Sağlık", "Çocuk Gelişimi", "Büro Yönetimi", "Süt ve Besi Hayvancılığı"];
$ogrenci = null;
if (isset($_GET['duzenle'])) {
    $bul = $db->prepare("SELECT * FROM ogrenciler WHERE ogrenciler_id = ?");
    $bul->execute([$_GET['duzenle']]);
    $ogrenci = $bul->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Öğrenci Formu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h5 class="mb-0"><?php echo $ogrenci ? "Bilgileri Güncelle" : "Yeni Öğrenci Ekle"; ?></h5>
                </div>
                <div class="card-body">
                    <form action="islem.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $ogrenci['ogrenciler_id'] ?? ''; ?>">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Ad Soyad</label>
                            <input type="text" name="ad_soyad" class="form-control" value="<?php echo $ogrenci['ogrenciler_ad_soyad'] ?? ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Öğrenci No</label>
                            <input type="text" name="ogrenci_no" class="form-control" value="<?php echo $ogrenci['ogrenciler_no'] ?? ''; ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Bölüm</label>
                            <select name="bolum" class="form-select">
                                <?php foreach($bolumler as $b): ?>
                                    <option value="<?php echo $b; ?>" <?php echo (isset($ogrenci) && $ogrenci['ogrenciler_bolum'] == $b) ? 'selected' : ''; ?>><?php echo $b; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" name="<?php echo $ogrenci ? 'ogrenci_guncelle' : 'ogrenci_ekle'; ?>" class="btn btn-success w-100 fw-bold">KAYDET</button>
                        <a href="index.php" class="btn btn-light w-100 mt-2">Vazgeç</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>