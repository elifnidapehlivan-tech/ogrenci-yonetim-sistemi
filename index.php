<?php 
// 1. Veritabanı bağlantısını db.php üzerinden yapıyoruz.
include 'db.php';

// 2. Bölüm listesini tanımlıyoruz.
$bolumler = ["Bilgisayar Teknolojileri", "Laborant ve Veteriner Sağlık", "Çocuk Gelişimi", "Büro Yönetimi", "Süt ve Besi Hayvancılığı"];

// 3. Arama parametrelerini alıyoruz.
$ara = isset($_GET['ara']) ? $_GET['ara'] : '';
$bolum_ara = isset($_GET['bolum_ara']) ? $_GET['bolum_ara'] : '';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>AEÜ Öğrenci Yönetimi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .ust-bant { background: #003366; color: white; padding: 25px; text-align: center; border-bottom: 5px solid #d4af37; margin-bottom: 30px; }
        .bolum-card { border: none; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.08); background: white; margin-bottom: 25px; overflow: hidden; }
        .card-header { background: #003366; color: white; font-weight: bold; padding: 12px; }
    </style>
</head>
<body>

<div class="ust-bant">
    <h2>AHİ EVRAN ÜNİVERSİTESİ</h2>
    <a href="ekle.php" class="btn btn-warning btn-sm mt-2 fw-bold">+ YENİ ÖĞRENCİ EKLE</a>
</div>

<div class="container">
    <?php if(isset($_GET['durum']) && $_GET['durum'] == "mukerrer_no"): ?>
        <div class="alert alert-danger text-center"><strong>HATA:</strong> Bu öğrenci numarası zaten kayıtlı!</div>
    <?php endif; ?>

    <div class="card p-3 mb-4 shadow-sm">
        <form action="index.php" method="GET" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="ara" class="form-control" placeholder="İsim veya no ile ara..." value="<?php echo $ara; ?>">
            </div>
            <div class="col-md-5">
                <select name="bolum_ara" class="form-select">
                    <option value="">Tüm Bölümler</option>
                    <?php foreach($bolumler as $b): ?>
                        <option value="<?php echo $b; ?>" <?php echo ($bolum_ara == $b) ? 'selected' : ''; ?>><?php echo $b; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Ara</button>
            </div>
        </form>
    </div>

    <div class="row">
        <?php 
        foreach($bolumler as $bolum_adi) {
            // Eğer belirli bir bölüm aratılmışsa diğerlerini gösterme
            if (!empty($bolum_ara) && $bolum_ara != $bolum_adi) continue;

            // Sorguyu her bölüm için ayrı çalıştırıyoruz
            $sql = "SELECT * FROM ogrenciler WHERE ogrenciler_bolum = ?";
            $parametreler = [$bolum_adi];

            // İsim araması varsa ekliyoruz
            if (!empty($ara)) {
                $sql .= " AND (ogrenciler_ad_soyad LIKE ? OR ogrenciler_no LIKE ?)";
                $parametreler[] = "%$ara%";
                $parametreler[] = "%$ara%";
            }

            $sorgu = $db->prepare($sql . " ORDER BY ogrenciler_ad_soyad ASC");
            $sorgu->execute($parametreler);

            if ($sorgu->rowCount() > 0): ?>
                <div class="col-md-6">
                    <div class="bolum-card">
                        <div class="card-header"><?php echo $bolum_adi; ?></div>
                        <div class="p-2">
                            <table class="table table-sm table-hover mb-0 align-middle">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Ad Soyad</th>
                                        <th class="text-end">İşlem</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while($satir = $sorgu->fetch(PDO::FETCH_ASSOC)): ?>
                                        <tr>
                                            <td><?php echo $satir['ogrenciler_no']; ?></td>
                                            <td><strong><?php echo $satir['ogrenciler_ad_soyad']; ?></strong></td>
                                            <td class="text-end">
                                                <a href="ekle.php?duzenle=<?php echo $satir['ogrenciler_id']; ?>" class="btn btn-link btn-sm p-0 me-2">Düzenle</a>
                                                <a href="islem.php?sil=<?php echo $satir['ogrenciler_id']; ?>" class="btn btn-link btn-sm p-0 text-danger" onclick="return confirm('Silmek istediğinize emin misiniz?')">Sil</a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php endif; 
        } ?>
    </div>
</div>
</body>
</html>