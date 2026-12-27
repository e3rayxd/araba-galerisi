<?php
require 'giris_kontrol.php';
require_once 'fonksiyonlar.php';

$baslik = 'Yönetim';
$json_dosya  = 'arabalar.json';
$satis_dosya = 'satislar.txt';

$arabalar = file_exists($json_dosya) ? json_decode(file_get_contents($json_dosya), true) : [];
if (!is_array($arabalar)) {
    $arabalar = [];
}

$mesaj = '';

// Sat veya Sil işlemi
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['sat_id'])) {
        $sat_id = (int)$_POST['sat_id'];
        foreach ($arabalar as $i => $a) {
            if ((int)$a['id'] === $sat_id) {
                $satir = date('Y-m-d') . ';' . $a['marka'] . ';' . $a['model'] . ';' . $a['fiyat'] . PHP_EOL;
                file_put_contents($satis_dosya, $satir, FILE_APPEND | LOCK_EX);

                unset($arabalar[$i]);
                $arabalar = array_values($arabalar);
                file_put_contents($json_dosya, json_encode($arabalar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                $mesaj = e($a['marka'] . ' ' . $a['model']) . ' satıldı ve satislar.txt dosyasına kaydedildi!';
                break;
            }
        }
    } elseif (isset($_POST['sil_id'])) {
        $sil_id = (int)$_POST['sil_id'];
        $arabalar = array_values(array_filter($arabalar, fn($a) => (int)$a['id'] !== $sil_id));
        file_put_contents($json_dosya, json_encode($arabalar, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $mesaj = 'Araba silindi.';
    }
}

require 'ust.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1>Arabalar</h1>
  <a href="araba_ekle.php" class="btn btn-success">+ Yeni araba</a>
</div>

<?php if ($mesaj): ?>
  <div class="alert alert-success"><?= $mesaj ?></div>
<?php endif; ?>

<table class="table table-striped align-middle">
  <thead>
    <tr>
      <th>#</th>
      <th>Marka / model</th>
      <th>Yıl</th>
      <th>Fiyat</th>
      <th class="text-end">İşlemler</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($arabalar)): ?>
      <tr>
        <td colspan="5" class="text-center text-muted">Kayıtlı araba yok.</td>
      </tr>
    <?php endif; ?>
    <?php foreach ($arabalar as $a): ?>
      <tr>
        <td><?= (int)$a['id'] ?></td>
        <td><?= e($a['marka'] . ' ' . $a['model']) ?></td>
        <td><?= (int)$a['yil'] ?></td>
        <td><?= number_format($a['fiyat'], 0, ',', '.') ?> ₺</td>
        <td class="text-end">
          <form method="post" class="d-inline">
            <input type="hidden" name="sat_id" value="<?= (int)$a['id'] ?>">
            <button type="submit" class="btn btn-success btn-sm">Sat</button>
          </form>
          <form method="post" class="d-inline" onsubmit="return confirm('Bu arabayı silmek istediğine emin misin?');">
            <input type="hidden" name="sil_id" value="<?= (int)$a['id'] ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm">Sil</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

<?php require 'alt.php'; ?>