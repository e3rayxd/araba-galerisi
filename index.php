<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Vitrin: arabalar.json'dan okur, satislar.txt'ye satış yazar ve toplam satışı gösterir
require_once 'fonksiyonlar.php';
$baslik = 'Galerideki arabalar';

$json_dosya  = 'arabalar.json';
$satis_dosya = 'satislar.txt';

$ara    = trim($_GET['ara'] ?? '');
$sirala = $_GET['sirala'] ?? 'varsayilan';

// Tüm arabaları arabalar.json dosyasından oku
$tum_arabalar = file_exists($json_dosya) ? json_decode(file_get_contents($json_dosya), true) : [];
if (!is_array($tum_arabalar)) {
    $tum_arabalar = [];
}

// Satış işlemi ("Sat" butonuna basıldığında satislar.txt'ye tarih;marka;model;fiyat yazar)
// Satış işlemi ("Sat" butonuna basıldığında satislar.txt'ye yazar ve arabalar.json'dan siler)
$satis_mesaj = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sat_id'])) {
    $sat_id = (int)$_POST['sat_id'];
    foreach ($tum_arabalar as $index => $a) {
        if ((int)$a['id'] === $sat_id) {
            // 1) satislar.txt'ye ekle
            $satir = date('Y-m-d') . ';' . $a['marka'] . ';' . $a['model'] . ';' . $a['fiyat'] . PHP_EOL;
            file_put_contents($satis_dosya, $satir, FILE_APPEND | LOCK_EX);

            // 2) arabalar.json dosyasından sil ve kaydet
            unset($tum_arabalar[$index]);
            $tum_arabalar = array_values($tum_arabalar);
            file_put_contents($json_dosya, json_encode($tum_arabalar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            $satis_mesaj = e($a['marka'] . ' ' . $a['model']) . ' satıldı, satislar.txt dosyasına kaydedildi ve vitrinden kaldırıldı!';
            break;
        }
    }
}

// 1) Arama filtresi
if ($ara !== '') {
    $arabalar = array_values(array_filter($tum_arabalar, function ($a) use ($ara) {
        return mb_stripos($a['marka'] . ' ' . $a['model'], $ara, 0, 'UTF-8') !== false;
    }));
} else {
    $arabalar = $tum_arabalar;
}

// 2) Üç sıralama seçeneği
if ($sirala === 'fiyat_artan') {
    $arabalar = kabarcik_sirala($arabalar);
} elseif ($sirala === 'fiyat_azalan') {
    usort($arabalar, fn($a, $b) => (float)$b['fiyat'] <=> (float)$a['fiyat']);
} elseif ($sirala === 'yil_yeni') {
    usort($arabalar, fn($a, $b) => (int)$b['yil'] <=> (int)$a['yil']);
}

// 3) kabarcik_sirala ile usort sonucunu karşılaştır
$kabarcik_sonuc = kabarcik_sirala($arabalar);
$usort_sonuc    = $arabalar;
usort($usort_sonuc, fn($a, $b) => (float)$a['fiyat'] <=> (float)$b['fiyat']);
$siralama_esit_mi = (array_column($kabarcik_sonuc, 'fiyat') === array_column($usort_sonuc, 'fiyat'));

// 4) satislar.txt dosyasından toplam satış tutarını hesapla
$toplam_satis = 0;
$satis_sayisi = 0;
if (file_exists($satis_dosya)) {
    $satirlar = file($satis_dosya, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($satirlar as $satir) {
        $parcalar = explode(';', $satir); // [0]=tarih, [1]=marka, [2]=model, [3]=fiyat
        if (isset($parcalar[3])) {
            $toplam_satis += (float)$parcalar[3];
            $satis_sayisi++;
        }
    }
}

require 'ust.php';
?>

<?php if ($satis_mesaj): ?>
  <div class="alert alert-success"><?= $satis_mesaj ?></div>
<?php endif; ?>

<form class="row g-2 mb-4" method="get">
  <div class="col-md-6">
    <input class="form-control" name="ara" value="<?= e($ara) ?>" placeholder="Marka veya model ara...">
  </div>
  <div class="col-md-4">
    <select class="form-select" name="sirala">
      <option value="varsayilan" <?= $sirala === 'varsayilan' ? 'selected' : '' ?>>Sıralama: En Yeni Eklenen</option>
      <option value="fiyat_artan" <?= $sirala === 'fiyat_artan' ? 'selected' : '' ?>>Fiyat: Ucuzdan Pahalıya (Kabarcık)</option>
      <option value="fiyat_azalan" <?= $sirala === 'fiyat_azalan' ? 'selected' : '' ?>>Fiyat: Pahalıdan Ucuza (usort)</option>
      <option value="yil_yeni" <?= $sirala === 'yil_yeni' ? 'selected' : '' ?>>Model Yılı: Yeniden Eskiye</option>
    </select>
  </div>
  <div class="col-md-2 d-grid">
    <button class="btn btn-primary">Uygula</button>
  </div>
</form>

<div class="alert alert-secondary py-2 small">
  <strong>Algoritma Kontrolü:</strong> <code>kabarcik_sirala()</code> ve PHP <code>usort()</code> fiyata göre sıralama sonuçları
  <?= $siralama_esit_mi ? '<span class="badge bg-success">Birebir Eşleşiyor ✓</span>' : '<span class="badge bg-danger">Farklı ✗</span>' ?>
</div>

<?php if (!$arabalar): ?>
  <div class="alert alert-info">
    Henüz araba yok veya aradığınız kritere uygun araba bulunamadı.
    <a href="araba_ekle.php" class="alert-link">Buradan yeni araba ekleyin.</a>
  </div>
<?php endif; ?>

<div class="row g-3">
  <?php foreach ($arabalar as $a): ?>
    <div class="col-md-4">
      <div class="card h-100">
        <?php if (!empty($a['resim'])): ?>
          <img src="<?= e($a['resim']) ?>" class="card-img-top" alt="<?= e($a['marka'] . ' ' . $a['model']) ?>">
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><?= e($a['marka']) ?> <?= e($a['model']) ?></h5>
          <p class="card-text text-muted"><?= e($a['yil']) ?> · <?= number_format($a['km'], 0, ',', '.') ?> km · <?= e($a['yakit']) ?></p>
          <p class="fs-5 fw-bold"><?= number_format($a['fiyat'], 0, ',', '.') ?> ₺</p>
          <div class="d-flex gap-2">
            <a href="arac.php?id=<?= (int)$a['id'] ?>" class="btn btn-outline-primary btn-sm">Ayrıntı</a>
            <form method="post" class="d-inline">
              <input type="hidden" name="sat_id" value="<?= (int)$a['id'] ?>">
              <button type="submit" class="btn btn-success btn-sm">Sat</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<div class="alert alert-dark mt-4 d-flex justify-content-between align-items-center">
  <span><strong>Toplam Satış Adedi:</strong> <?= $satis_sayisi ?></span>
  <span class="fs-5"><strong>Toplam Satış Tutarı:</strong> <?= number_format($toplam_satis, 0, ',', '.') ?> ₺</span>
</div>

<?php require 'alt.php'; ?>