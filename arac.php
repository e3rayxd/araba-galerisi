<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'fonksiyonlar.php';

$id = (int)($_GET['id'] ?? 0);
$json_dosya = 'arabalar.json';
$arabalar = file_exists($json_dosya) ? json_decode(file_get_contents($json_dosya), true) : [];
if (!is_array($arabalar)) {
    $arabalar = [];
}

$a = null;
foreach ($arabalar as $araba) {
    if ((int)$araba['id'] === $id) {
        $a = $araba;
        break;
    }
}

if (!is_array($a)) {
    header('Location: index.php');
    exit;
}

$baslik = $a['marka'] . ' ' . $a['model'];
require 'ust.php';
?>
<a href="index.php">← Vitrine dön</a>
<h1 class="mt-3"><?= e($a['marka']) ?> <?= e($a['model']) ?></h1>
<?php if (!empty($a['resim'])): ?>
  <img src="<?= e($a['resim']) ?>" class="img-fluid rounded mb-3" style="max-width:480px" alt="<?= e($baslik) ?>">
<?php endif; ?>
<table class="table w-auto">
  <tr><th>Yıl</th><td><?= e($a['yil']) ?></td></tr>
  <tr><th>Kilometre</th><td><?= number_format($a['km'], 0, ',', '.') ?> km</td></tr>
  <tr><th>Yakıt</th><td><?= e($a['yakit']) ?></td></tr>
  <tr><th>Fiyat</th><td><?= number_format($a['fiyat'], 0, ',', '.') ?> ₺</td></tr>
</table>
<?php if (!empty($a['aciklama'])): ?>
  <p><?= nl2br(e($a['aciklama'])) ?></p>
<?php endif; ?>
<?php require 'alt.php'; ?>