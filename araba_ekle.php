<?php
require 'giris_kontrol.php';
require_once 'fonksiyonlar.php';
$baslik = 'Araba Ekle';

$dosya = 'arabalar.json';
$mesaj = '';
$hata  = '';

// Mevcut arabaları oku
$arabalar = file_exists($dosya) ? json_decode(file_get_contents($dosya), true) : [];
if (!is_array($arabalar)) {
    $arabalar = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $marka = trim($_POST['marka'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $yil   = (int)($_POST['yil'] ?? 0);
    $km    = (int)($_POST['km'] ?? 0);
    $yakit = trim($_POST['yakit'] ?? 'Benzin');
    $fiyat = (float)($_POST['fiyat'] ?? 0);
    $resim = trim($_POST['resim'] ?? '');

    if ($marka === '' || $model === '' || $yil <= 1900 || $fiyat <= 0) {
        $hata = 'Lütfen marka, model, geçerli yıl ve fiyat alanlarını doldurun.';
    } else {
        // Yeni ID belirle
        $yeni_id = 1;
        if (!empty($arabalar)) {
            $id_listesi = array_column($arabalar, 'id');
            $yeni_id = max($id_listesi) + 1;
        }

        $yeni_araba = [
            'id'      => $yeni_id,
            'marka'   => $marka,
            'model'   => $model,
            'yil'     => $yil,
            'km'      => $km,
            'yakit'   => $yakit,
            'fiyat'   => $fiyat,
            'resim'   => $resim,
            'eklenme' => date('Y-m-d H:i:s')
        ];

        $arabalar[] = $yeni_araba;
        file_put_contents($dosya, json_encode($arabalar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $mesaj = e($marka . ' ' . $model) . ' başarıyla arabalar.json dosyasına eklendi!';
    }
}

require 'ust.php';
?>

<div class="alert alert-success">
  Merhaba, <strong><?= e($_SESSION['kadi']) ?></strong>! Buradan galeriye kalıcı olarak yeni araba ekleyebilirsin.
</div>

<?php if ($hata): ?>
  <div class="alert alert-danger"><?= e($hata) ?></div>
<?php endif; ?>

<?php if ($mesaj): ?>
  <div class="alert alert-info">
    <?= $mesaj ?> — <a href="index.php" class="alert-link">Vitrine dön</a>
  </div>
<?php endif; ?>

<form method="post" class="card p-4 shadow-sm">
  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label">Marka</label>
      <input type="text" name="marka" class="form-control" required placeholder="Örn: Renault">
    </div>
    <div class="col-md-6">
      <label class="form-label">Model</label>
      <input type="text" name="model" class="form-control" required placeholder="Örn: Clio 4">
    </div>
    <div class="col-md-4">
      <label class="form-label">Yıl</label>
      <input type="number" name="yil" class="form-control" required min="1950" max="2027" value="2020">
    </div>
    <div class="col-md-4">
      <label class="form-label">KM</label>
      <input type="number" name="km" class="form-control" required min="0" value="50000">
    </div>
    <div class="col-md-4">
      <label class="form-label">Yakıt</label>
      <select name="yakit" class="form-select">
        <option value="Benzin">Benzin</option>
        <option value="Dizel">Dizel</option>
        <option value="Hibrit">Hibrit</option>
        <option value="Elektrik">Elektrik</option>
        <option value="LPG">LPG</option>
      </select>
    </div>
    <div class="col-md-6">
      <label class="form-label">Fiyat (₺)</label>
      <input type="number" name="fiyat" class="form-control" required min="1" step="0.01" placeholder="Örn: 650000">
    </div>
    <div class="col-md-6">
      <label class="form-label">Resim URL (İsteğe bağlı)</label>
      <input type="text" name="resim" class="form-control" placeholder="https://... veya boş bırakın">
    </div>
  </div>
  <div class="mt-4">
    <button type="submit" class="btn btn-primary">Arabayı Kaydet</button>
    <a href="index.php" class="btn btn-outline-secondary ms-2">İptal</a>
  </div>
</form>

<?php require 'alt.php'; ?>