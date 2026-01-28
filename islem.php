<?php
include 'db.php';

// İsimlerin baş harfini büyüten fonksiyon
function isimFormatla($isim) {
    return mb_convert_case($isim, MB_CASE_TITLE, "UTF-8");
}

// ÖĞRENCİ EKLEME
if(isset($_POST['ogrenci_ekle'])) {
    $ad_soyad = isimFormatla($_POST['ad_soyad']);
    $ogrenci_no = $_POST['ogrenci_no'];

    // NUMARA KONTROLÜ: Bu numara zaten var mı?
    $kontrol = $db->prepare("SELECT * FROM ogrenciler WHERE ogrenciler_no = ?");
    $kontrol->execute([$ogrenci_no]);

    if ($kontrol->rowCount() > 0) {
        // Numara zaten varsa hata ile geri gönder
        header("Location: index.php?durum=mukerrer_no");
        exit;
    } else {
        // Numara yoksa kaydı yap
        $sorgu = $db->prepare("INSERT INTO ogrenciler SET ogrenciler_ad_soyad=?, ogrenciler_no=?, ogrenciler_bolum=?, ogrenciler_kayıt_tarihi=NOW()");
        $sorgu->execute([$ad_soyad, $ogrenci_no, $_POST['bolum']]);
        header("Location: index.php?durum=eklendi");
        exit;
    }
}

// ÖĞRENCİ GÜNCELLEME
if(isset($_POST['ogrenci_guncelle'])) {
    $id = $_POST['id'];
    $ad_soyad = isimFormatla($_POST['ad_soyad']);
    $ogrenci_no = $_POST['ogrenci_no'];

    // GÜNCELLEME KONTROLÜ: Başka bir öğrenci bu numarayı kullanıyor mu?
    $kontrol = $db->prepare("SELECT * FROM ogrenciler WHERE ogrenciler_no = ? AND ogrenciler_id != ?");
    $kontrol->execute([$ogrenci_no, $id]);

    if ($kontrol->rowCount() > 0) {
        header("Location: index.php?durum=mukerrer_no");
        exit;
    } else {
        $sorgu = $db->prepare("UPDATE ogrenciler SET ogrenciler_ad_soyad=?, ogrenciler_no=?, ogrenciler_bolum=? WHERE ogrenciler_id=?");
        $sorgu->execute([$ad_soyad, $ogrenci_no, $_POST['bolum'], $id]);
        header("Location: index.php?durum=guncellendi");
        exit;
    }
}

// SİLME VE ID SIFIRLAMA
if(isset($_GET['sil'])) {
    $sil = $db->prepare("DELETE FROM ogrenciler WHERE ogrenciler_id=?");
    if($sil->execute([$_GET['sil']])) {
        $db->query("SET @count = 0;");
        $db->query("UPDATE ogrenciler SET ogrenciler_id = (@count := @count + 1);");
        $db->query("ALTER TABLE ogrenciler AUTO_INCREMENT = 1;");
        header("Location: index.php?durum=silindi");
    }
    exit;
}
?>