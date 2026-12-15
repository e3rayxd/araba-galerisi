<?php
// Vitrin: Arama kutusu, 3 sıralama seçeneği ve kabarcik_sirala vs usort karşılaştırması
require 'baglanti.php';
require_once 'fonksiyonlar.php';
$baslik = 'Galerideki arabalar';

$ara    = trim($_GET['ara'] ?? '');
$sirala = $_GET['sirala'] ?? 'varsayilan';

// Tüm arabaları çek
$sorgu = $db->query('SELECT * FROM arabalar ORDER BY eklenme DESC');
$tum_arabalar = $sorgu->fetchAll();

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

require 'ust.php';
?>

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
  <div class="alert alert-info">Aradığınız kritere uygun araba yok.</div>
<?php endif; ?>

<div class="row g-3">
  <?php foreach ($arabalar as $a): ?>
    <div class="col-md-4">
      <div class="card h-100">
        <?php if ($a['resim']): ?>
          <img src="<?= e($a['resim']) ?>" class="card-img-top" alt="<?= e($a['marka'] . ' ' . $a['model']) ?>">
        <?php endif; ?>
        <div class="card-body">
          <h5 class="card-title"><?= e($a['marka']) ?> <?= e($a['model']) ?></h5>
          <p class="card-text text-muted"><?= e($a['yil']) ?> · <?= number_format($a['km'], 0, ',', '.') ?> km · <?= e($a['yakit']) ?></p>
          <p class="fs-5 fw-bold"><?= number_format($a['fiyat'], 0, ',', '.') ?> ₺</p>
          <a href="arac.php?id=<?= (int)$a['id'] ?>" class="btn btn-outline-primary btn-sm">Ayrıntı</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<?php require 'alt.php'; ?>
